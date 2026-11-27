<?php

namespace App\Http\Controllers;

use App\Models\Center;
use App\Models\SupportTicket;
use App\Models\SupportTicketAttachment;
use App\Models\SupportTicketReply;
use App\Services\AuditService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class SupportTicketController extends Controller
{
    public function index(Request $request)
    {
        $user  = auth()->user();
        $query = SupportTicket::with(['center', 'user'])
            ->withCount(['replies', 'attachments'])
            ->orderByDesc('updated_at');

        if ($user->isCenterCoordinator()) {
            $query->where('user_id', $user->id);
        } elseif ($request->filled('center_id')) {
            $query->where('center_id', $request->center_id);
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('ticket_number', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $tickets = $query->paginate(15)->withQueryString();

        // Lifecycle summary counts scoped to current user role
        $baseStatsQuery = SupportTicket::query();
        if ($user->isCenterCoordinator()) {
            $baseStatsQuery->where('user_id', $user->id);
        }

        $stats = [
            'total'       => (clone $baseStatsQuery)->count(),
            'open'        => (clone $baseStatsQuery)->where('status', 'Open')->count(),
            'in_progress' => (clone $baseStatsQuery)->where('status', 'In Progress')->count(),
            'resolved'    => (clone $baseStatsQuery)->where('status', 'Resolved')->count(),
            'closed'      => (clone $baseStatsQuery)->where('status', 'Closed')->count(),
        ];

        $centers = $user->isDistrictAdmin()
            ? Center::where('is_deleted', 0)->orderBy('center_name')->get()
            : collect();

        return view('support.index', compact('tickets', 'stats', 'centers'));
    }

    public function create()
    {
        if (!auth()->user()->isCenterCoordinator()) {
            abort(403, 'Only Center Coordinators can submit new support tickets.');
        }

        return view('support.create');
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        if (!$user->isCenterCoordinator()) {
            abort(403, 'Only Center Coordinators can submit new support tickets.');
        }

        $validated = $request->validate([
            'category'      => ['required', Rule::in(SupportTicket::CATEGORIES)],
            'priority'      => ['required', Rule::in(SupportTicket::PRIORITIES)],
            'subject'       => ['required', 'string', 'max:255'],
            'description'   => ['required', 'string', 'max:5000'],
            'attachments'   => ['nullable', 'array', 'max:10'],
            'attachments.*' => ['file', 'mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx,xls,xlsx,csv,txt,zip', 'max:10240'],
        ], [
            'attachments.max'      => 'You can upload up to 10 supporting files at once.',
            'attachments.*.mimes'  => 'Allowed file types: Images (JPG, PNG, GIF, WEBP), PDF, Word, Excel, CSV, TXT, ZIP.',
            'attachments.*.max'    => 'Each supporting file must not exceed 10 MB.',
        ]);

        $ticket = DB::transaction(function () use ($validated, $request, $user) {
            $ticket = SupportTicket::create([
                'ticket_number' => 'TKT-' . strtoupper(uniqid()),
                'center_id'     => $user->center_id,
                'user_id'       => $user->id,
                'category'      => $validated['category'],
                'priority'      => $validated['priority'],
                'subject'       => $validated['subject'],
                'description'   => $validated['description'],
                'status'        => 'Open',
            ]);

            // Format human-friendly ticket number with ID
            $ticketNumber = sprintf('TKT-%s-%04d', now()->format('Ym'), $ticket->id);
            $ticket->update(['ticket_number' => $ticketNumber]);

            $uploadedCount = 0;
            if ($request->hasFile('attachments')) {
                $uploadedCount = $this->storeAttachments($request->file('attachments'), $ticket->id, null, $user->id);
            }

            AuditService::log(
                'Support & Feedback',
                'Ticket Submitted',
                "Submitted {$ticket->category} ticket '{$ticket->ticket_number}': {$ticket->subject}",
                $ticket->id,
                'SupportTicket'
            );

            $centerName     = $user->center?->center_name ?? $user->name;
            $attachmentNote = $uploadedCount > 0 ? " with {$uploadedCount} attachment(s)" : '';

            // Notify all District Admins
            NotificationService::notifyDistrictAdmins(
                "New {$ticket->category}: {$ticket->ticket_number}",
                "{$centerName} submitted a {$ticket->category} ('{$ticket->subject}', Priority: {$ticket->priority}){$attachmentNote}.",
                $ticket->category === 'Complaint' ? 'warning' : 'info',
                'support',
                $ticket->id
            );

            // Notify the submitting Center Coordinator as confirmation
            NotificationService::send(
                $user->id,
                "Submission Received: {$ticket->ticket_number}",
                "Your {$ticket->category} ('{$ticket->subject}') has been submitted to the District Admin. Current Status: Open.",
                'success',
                'support',
                $ticket->id
            );

            return $ticket;
        });

        return redirect()->route('support.show', $ticket)
            ->with('success', "Your {$ticket->category} ({$ticket->ticket_number}) has been submitted to the District Admin.");
    }

    public function show(SupportTicket $ticket)
    {
        $this->authorizeAccess($ticket);

        $ticket->load([
            'center',
            'user',
            'initialAttachments',
            'replies.user',
            'replies.attachments',
        ]);

        return view('support.show', compact('ticket'));
    }

    public function reply(Request $request, SupportTicket $ticket)
    {
        $this->authorizeAccess($ticket);

        $user = auth()->user();

        if ($ticket->status === 'Closed' && $user->isCenterCoordinator()) {
            return back()->with('error', 'This ticket is closed. It must be reopened before adding new replies.');
        }

        $validated = $request->validate([
            'message'       => ['required', 'string', 'max:5000'],
            'status'        => ['nullable', Rule::in(SupportTicket::STATUSES)],
            'attachments'   => ['nullable', 'array', 'max:10'],
            'attachments.*' => ['file', 'mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx,xls,xlsx,csv,txt,zip', 'max:10240'],
        ], [
            'attachments.max'     => 'You can upload up to 10 supporting files at once.',
            'attachments.*.mimes' => 'Allowed file types: Images (JPG, PNG, GIF, WEBP), PDF, Word, Excel, CSV, TXT, ZIP.',
            'attachments.*.max'   => 'Each supporting file must not exceed 10 MB.',
        ]);

        DB::transaction(function () use ($validated, $request, $ticket, $user) {
            $oldStatus = $ticket->status;

            $reply = SupportTicketReply::create([
                'support_ticket_id' => $ticket->id,
                'user_id'           => $user->id,
                'message'           => $validated['message'],
            ]);

            $uploadedCount = 0;
            if ($request->hasFile('attachments')) {
                $uploadedCount = $this->storeAttachments($request->file('attachments'), $ticket->id, $reply->id, $user->id);
            }
            $attachmentNote = $uploadedCount > 0 ? " ({$uploadedCount} attachment(s) uploaded)" : '';

            // Update lifecycle status and send notifications
            if ($user->isDistrictAdmin()) {
                $newStatus = !empty($validated['status'])
                    ? $validated['status']
                    : ($ticket->status === 'Open' ? 'In Progress' : $ticket->status);

                $this->applyStatusTransition($ticket, $newStatus);

                // Notify the Center Coordinator about the Admin's reply
                NotificationService::send(
                    $ticket->user_id,
                    "Admin Response on {$ticket->ticket_number}",
                    "District Admin replied to your {$ticket->category} ('{$ticket->subject}'){$attachmentNote}.",
                    $newStatus === 'Resolved' ? 'success' : 'info',
                    'support',
                    $ticket->id
                );

                // If the status also changed during this reply, send a dedicated status lifecycle notification
                if ($oldStatus !== $newStatus) {
                    NotificationService::send(
                        $ticket->user_id,
                        "Status Updated: {$ticket->ticket_number}",
                        "Your {$ticket->category} ('{$ticket->subject}') status changed from '{$oldStatus}' to '{$newStatus}'.",
                        $newStatus === 'Resolved' ? 'success' : ($newStatus === 'Closed' ? 'warning' : 'info'),
                        'support',
                        $ticket->id
                    );
                }
            } else {
                // If coordinator replies on a Resolved ticket, move it back to In Progress
                $statusChangedNote = '';
                if ($ticket->status === 'Resolved') {
                    $this->applyStatusTransition($ticket, 'In Progress');
                    $statusChangedNote = " Status moved from 'Resolved' to 'In Progress'.";
                } else {
                    $ticket->touch();
                }

                $centerName = $user->center?->center_name ?? $user->name;
                NotificationService::notifyDistrictAdmins(
                    "New Reply on {$ticket->ticket_number}",
                    "{$centerName} added a reply on {$ticket->category} '{$ticket->subject}'{$attachmentNote}.{$statusChangedNote}",
                    'info',
                    'support',
                    $ticket->id
                );
            }

            AuditService::log(
                'Support & Feedback',
                'Ticket Reply Added',
                "Replied to ticket '{$ticket->ticket_number}' (Status: {$ticket->status})",
                $ticket->id,
                'SupportTicket'
            );
        });

        return back()->with('success', 'Your response has been posted.');
    }

    public function updateStatus(Request $request, SupportTicket $ticket)
    {
        if (!auth()->user()->isDistrictAdmin()) {
            abort(403, 'Only District Admins can update ticket status.');
        }

        $validated = $request->validate([
            'status' => ['required', Rule::in(SupportTicket::STATUSES)],
        ]);

        $oldStatus = $ticket->status;
        $newStatus = $validated['status'];

        if ($oldStatus === $newStatus) {
            return back()->with('info', "Ticket status is already '{$newStatus}'.");
        }

        DB::transaction(function () use ($ticket, $oldStatus, $newStatus) {
            $this->applyStatusTransition($ticket, $newStatus);

            NotificationService::send(
                $ticket->user_id,
                "Status Updated: {$ticket->ticket_number}",
                "Your {$ticket->category} ('{$ticket->subject}') status changed from '{$oldStatus}' to '{$newStatus}'.",
                $newStatus === 'Resolved' ? 'success' : 'info',
                'support',
                $ticket->id
            );

            AuditService::log(
                'Support & Feedback',
                'Ticket Status Updated',
                "Updated ticket '{$ticket->ticket_number}' status from '{$oldStatus}' to '{$newStatus}'",
                $ticket->id,
                'SupportTicket'
            );
        });

        return back()->with('success', "Ticket status updated to '{$newStatus}'.");
    }

    public function destroy(SupportTicket $ticket)
    {
        if (!auth()->user()->isDistrictAdmin()) {
            abort(403, 'Only District Admins can permanently delete tickets.');
        }

        $ticketNum      = $ticket->ticket_number;
        $ticketId       = $ticket->id;
        $ticketUserId   = $ticket->user_id;
        $ticketCategory = $ticket->category;
        $ticketSubject  = $ticket->subject;

        DB::transaction(function () use ($ticket, $ticketNum, $ticketId, $ticketUserId, $ticketCategory, $ticketSubject) {
            foreach ($ticket->attachments as $att) {
                if ($att->file_path && Storage::disk('public')->exists($att->file_path)) {
                    Storage::disk('public')->delete($att->file_path);
                }
            }

            $ticket->delete();

            if ($ticketUserId && \App\Models\User::where('id', $ticketUserId)->exists()) {
                NotificationService::send(
                    $ticketUserId,
                    "Ticket Deleted: {$ticketNum}",
                    "Your {$ticketCategory} ('{$ticketSubject}', {$ticketNum}) was permanently removed by the District Admin.",
                    'danger',
                    'support',
                    null
                );
            }

            AuditService::log(
                'Support & Feedback',
                'Ticket Permanently Deleted',
                "Permanently deleted support ticket '{$ticketNum}'",
                $ticketId,
                'SupportTicket'
            );
        });

        return redirect()->route('support.index')
            ->with('success', "Ticket '{$ticketNum}' has been permanently deleted.");
    }

    private function applyStatusTransition(SupportTicket $ticket, string $newStatus): void
    {
        $updates = ['status' => $newStatus];

        if ($newStatus === 'Resolved' && !$ticket->resolved_at) {
            $updates['resolved_at'] = now();
        } elseif (in_array($newStatus, ['Open', 'In Progress'])) {
            $updates['resolved_at'] = null;
            $updates['closed_at']   = null;
        }

        if ($newStatus === 'Closed') {
            $updates['closed_at'] = now();
            if (!$ticket->resolved_at) {
                $updates['resolved_at'] = now();
            }
        }

        $ticket->update($updates);
    }

    private function storeAttachments(array $files, int $ticketId, ?int $replyId, int $userId): int
    {
        $count = 0;
        foreach (array_filter($files) as $file) {
            if (!$file || !$file->isValid()) {
                continue;
            }
            $path = $file->store("support-tickets/{$ticketId}", 'public');

            SupportTicketAttachment::create([
                'support_ticket_id'       => $ticketId,
                'support_ticket_reply_id' => $replyId,
                'file_name'               => $file->getClientOriginalName(),
                'file_path'               => $path,
                'file_type'               => $file->getClientMimeType(),
                'file_size'               => $file->getSize(),
                'uploaded_by'             => $userId,
            ]);
            $count++;
        }
        return $count;
    }

    private function authorizeAccess(SupportTicket $ticket): void
    {
        $user = auth()->user();

        if ($user->isCenterCoordinator() && (int) $ticket->user_id !== (int) $user->id) {
            abort(403, 'You do not have permission to view this ticket.');
        }
    }
}

