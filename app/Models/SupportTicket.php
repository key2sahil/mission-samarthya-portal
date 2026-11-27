<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupportTicket extends Model
{
    protected $fillable = [
        'ticket_number',
        'center_id',
        'user_id',
        'category',
        'priority',
        'subject',
        'description',
        'status',
        'resolved_at',
        'closed_at',
    ];

    protected $casts = [
        'resolved_at' => 'datetime',
        'closed_at'   => 'datetime',
    ];

    public const CATEGORIES = ['Doubt', 'Complaint', 'Request', 'Feedback'];
    public const PRIORITIES = ['Low', 'Medium', 'High', 'Urgent'];
    public const STATUSES   = ['Open', 'In Progress', 'Resolved', 'Closed'];

    public function center()
    {
        return $this->belongsTo(Center::class, 'center_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function replies()
    {
        return $this->hasMany(SupportTicketReply::class, 'support_ticket_id')->orderBy('created_at', 'asc');
    }

    public function attachments()
    {
        return $this->hasMany(SupportTicketAttachment::class, 'support_ticket_id');
    }

    public function initialAttachments()
    {
        return $this->hasMany(SupportTicketAttachment::class, 'support_ticket_id')
            ->whereNull('support_ticket_reply_id');
    }

    public function getStatusBadgeClass(): string
    {
        return match ($this->status) {
            'Open'        => 'warning text-dark',
            'In Progress' => 'info text-dark',
            'Resolved'    => 'success',
            'Closed'      => 'secondary',
            default       => 'secondary',
        };
    }

    public function getCategoryBadgeClass(): string
    {
        return match ($this->category) {
            'Doubt'     => 'info text-dark',
            'Complaint' => 'danger',
            'Request'   => 'primary',
            'Feedback'  => 'success',
            default     => 'secondary',
        };
    }

    public function getPriorityBadgeClass(): string
    {
        return match ($this->priority) {
            'Low'    => 'light text-dark border',
            'Medium' => 'info text-dark',
            'High'   => 'warning text-dark',
            'Urgent' => 'danger',
            default  => 'secondary',
        };
    }
}

