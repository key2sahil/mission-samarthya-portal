<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ParticipantController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        if ($user->isCenterCoordinator()) {
            $participants = Participant::where('center_id', $user->center_id)->latest()->paginate(10);
        } else {
            $participants = Participant::with('center')->latest()->paginate(10);
        }
        
        return view('participants.index', compact('participants'));
    }

    public function create()
    {
        if (!auth()->user()->isCenterCoordinator()) {
            abort(403, 'Only Coordinators can register participants.');
        }
        return view('participants.create');
    }

    public function store(Request $request)
    {
        if (!auth()->user()->isCenterCoordinator()) {
            abort(403);
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'gender' => 'required|string',
            'dob' => 'required|date|before:today',
            'aadhaar_number' => 'required|digits:12',
            'mobile_number' => 'required|digits:10',
            'educational_qualification' => 'required|string',
            'current_educational_status' => 'required|string',
            'category' => 'required|string',
            'address' => 'required|string',
            'village' => 'required|string',
            'block' => 'required|string',
            'district' => 'required|string',
            'photo_data' => 'required|string'
        ]);

        $center_id = auth()->user()->center_id;

        // Check Unique Aadhaar per center
        $exists = Participant::where('center_id', $center_id)
            ->where('aadhaar_number', $data['aadhaar_number'])
            ->exists();
            
        if ($exists) {
            return back()->withErrors(['aadhaar_number' => 'This Aadhaar number is already registered at this center.'])->withInput();
        }

        // Process Base64 Image
        if (preg_match('/^data:image\/(\w+);base64,/', $data['photo_data'], $type)) {
            $data['photo_data'] = substr($data['photo_data'], strpos($data['photo_data'], ',') + 1);
            $type = strtolower($type[1]); // jpg, png, gif

            if (!in_array($type, [ 'jpg', 'jpeg', 'gif', 'png' ])) {
                return back()->withErrors(['photo_data' => 'invalid image type'])->withInput();
            }
            $data['photo_data'] = str_replace( ' ', '+', $data['photo_data'] );
            $data['photo_data'] = base64_decode($data['photo_data']);
            
            $fileName = 'participant_' . $center_id . '_' . $data['aadhaar_number'] . '_' . time() . '.' . $type;
            Storage::disk('public')->put('participants/' . $fileName, $data['photo_data']);
            $photo_path = 'participants/' . $fileName;
        } else {
            return back()->withErrors(['photo_data' => 'Invalid photo capture data.'])->withInput();
        }

        unset($data['photo_data']);
        $data['photo_path'] = $photo_path;
        $data['center_id'] = $center_id;
        $data['registration_status'] = 'Draft';

        Participant::create($data);

        return redirect()->route('participants.index')->with('success', 'Participant registered successfully as Draft.');
    }

    public function show(Participant $participant)
    {
        $participant->load('enrollments.batch.course', 'enrollments.batch.center');
        return view('participants.show', compact('participant'));
    }

    public function submit(Participant $participant)
    {
        if (!auth()->user()->isCenterCoordinator() || $participant->center_id !== auth()->user()->center_id) {
            abort(403);
        }

        if ($participant->registration_status !== 'Draft' && $participant->registration_status !== 'Rejected') {
            return back()->with('error', 'Only drafts or rejected profiles can be submitted.');
        }

        // Prevent duplicate initial submission requests (double click)
        $existingRequest = \App\Models\ApprovalRequest::where('type', 'participant')
            ->where('reference_id', $participant->id)
            ->where('status', 'Pending')
            ->first();

        if ($existingRequest) {
            return back()->with('error', 'This participant is already pending approval.');
        }

        $participant->update(['registration_status' => 'Submitted']);

        $approval = \App\Models\ApprovalRequest::create([
            'center_id' => $participant->center_id,
            'type' => 'participant',
            'reference_id' => $participant->id,
            'status' => 'Pending'
        ]);

        \App\Services\NotificationService::notifyDistrictAdmins(
            'New Participant Registered',
            "Center {$participant->center->center_name} has submitted registration for {$participant->name}.",
            'info',
            'approval',
            $approval->id
        );

        return back()->with('success', 'Participant profile submitted successfully and is now pending approval.');
    }
    
    public function requestEdit(Participant $participant)
    {
        if (!auth()->user()->isCenterCoordinator() || $participant->center_id !== auth()->user()->center_id) {
            abort(403);
        }
        
        if ($participant->registration_status !== 'Submitted' && $participant->registration_status !== 'Approved') {
            return back()->with('error', 'Only submitted or approved profiles require edit requests.');
        }
        
        // Prevent duplicate edit requests
        $existingRequest = \App\Models\ApprovalRequest::where('type', 'participant_edit')
            ->where('reference_id', $participant->id)
            ->where('status', 'Pending')
            ->first();

        if ($existingRequest) {
            return back()->with('error', 'An edit request for this profile is already pending.');
        }

        $approval = \App\Models\ApprovalRequest::create([
            'center_id' => $participant->center_id,
            'type' => 'participant_edit',
            'reference_id' => $participant->id,
            'status' => 'Pending'
        ]);

        \App\Services\NotificationService::notifyDistrictAdmins(
            'Participant Edit Requested',
            "Center {$participant->center->center_name} has requested permission to edit profile for {$participant->name}.",
            'warning',
            'approval',
            $approval->id
        );
        
        return back()->with('success', 'Edit request sent to District Admin.');
    }

    public function edit(Participant $participant)
    {
        if (!auth()->user()->isCenterCoordinator() || $participant->center_id !== auth()->user()->center_id) {
            abort(403);
        }

        if ($participant->registration_status !== 'Draft' && $participant->registration_status !== 'Rejected') {
            return back()->with('error', 'Only draft or rejected profiles can be edited.');
        }

        return view('participants.edit', compact('participant'));
    }

    public function update(Request $request, Participant $participant)
    {
        if (!auth()->user()->isCenterCoordinator() || $participant->center_id !== auth()->user()->center_id) {
            abort(403);
        }

        if ($participant->registration_status !== 'Draft' && $participant->registration_status !== 'Rejected') {
            return back()->with('error', 'Only draft or rejected profiles can be edited.');
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'gender' => 'required|string',
            'dob' => 'required|date|before:today',
            'aadhaar_number' => 'required|digits:12',
            'mobile_number' => 'required|digits:10',
            'educational_qualification' => 'required|string',
            'current_educational_status' => 'required|string',
            'category' => 'required|string',
            'address' => 'required|string',
            'village' => 'required|string',
            'block' => 'required|string',
            'district' => 'required|string',
            'photo_data' => 'nullable|string'
        ]);

        // Check Unique Aadhaar per center, excluding current participant
        $exists = Participant::where('center_id', $participant->center_id)
            ->where('aadhaar_number', $data['aadhaar_number'])
            ->where('id', '!=', $participant->id)
            ->exists();
            
        if ($exists) {
            return back()->withErrors(['aadhaar_number' => 'This Aadhaar number is already registered at this center.'])->withInput();
        }

        if (!empty($data['photo_data'])) {
            // Process Base64 Image
            if (preg_match('/^data:image\/(\w+);base64,/', $data['photo_data'], $type)) {
                $photoData = substr($data['photo_data'], strpos($data['photo_data'], ',') + 1);
                $type = strtolower($type[1]);

                if (!in_array($type, [ 'jpg', 'jpeg', 'gif', 'png' ])) {
                    return back()->withErrors(['photo_data' => 'invalid image type'])->withInput();
                }
                $photoData = str_replace(' ', '+', $photoData);
                $photoData = base64_decode($photoData);
                
                $fileName = 'participant_' . $participant->center_id . '_' . $data['aadhaar_number'] . '_' . time() . '.' . $type;
                Storage::disk('public')->put('participants/' . $fileName, $photoData);
                $data['photo_path'] = 'participants/' . $fileName;

                // Delete old photo if exists
                if ($participant->photo_path && Storage::disk('public')->exists($participant->photo_path)) {
                    Storage::disk('public')->delete($participant->photo_path);
                }
            } else {
                return back()->withErrors(['photo_data' => 'Invalid photo capture data.'])->withInput();
            }
        }
        
        unset($data['photo_data']);
        $participant->update($data);

        return redirect()->route('participants.index')->with('success', 'Participant profile updated successfully.');
    }
}
