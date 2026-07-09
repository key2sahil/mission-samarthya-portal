<?php

namespace App\Http\Controllers;

use App\Http\Requests\CoordinatorProfileRequest;
use App\Models\CoordinatorProfile;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CoordinatorProfileController extends Controller
{
    public function complete()
    {
        $user    = auth()->user();
        $profile = $user->coordinatorProfile ?? new CoordinatorProfile(['user_id' => $user->id]);

        return view('profile.complete', compact('profile', 'user'));
    }

    public function store(CoordinatorProfileRequest $request)
    {
        $user = auth()->user();
        $data = $request->validated();

        // Handle photograph upload
        if ($request->hasFile('photograph')) {
            $path = $request->file('photograph')->store("coordinator-photos/{$user->id}", 'public');
            $data['photograph'] = $path;
        }

        $profile = $user->coordinatorProfile;

        if ($profile && $profile->exists) {
            $profile->update($data);
        } else {
            $data['user_id'] = $user->id;
            CoordinatorProfile::create($data);
        }

        // Sync users.name with the full_name entered in the profile
        $user->update([
            'name'               => $data['full_name'],
            'profile_completed'  => true,
        ]);

        AuditService::log('Profile', 'Profile Completed', "Coordinator '{$data['full_name']}' completed their profile", $user->id, 'User');

        return redirect()->route('dashboard')
            ->with('success', 'Profile completed successfully. Welcome to Mission Samarthya Portal!');
    }

    public function show()
    {
        $user    = auth()->user();
        $profile = $user->coordinatorProfile;

        return view('profile.show', compact('user', 'profile'));
    }

    public function edit()
    {
        $user    = auth()->user();
        $profile = $user->coordinatorProfile;

        return view('profile.edit', compact('profile', 'user'));
    }

    public function update(CoordinatorProfileRequest $request)
    {
        $user    = auth()->user();
        $profile = $user->coordinatorProfile;
        $data    = $request->validated();

        if ($request->hasFile('photograph')) {
            // Remove old photo
            if ($profile->photograph) {
                Storage::disk('public')->delete($profile->photograph);
            }
            $data['photograph'] = $request->file('photograph')->store("coordinator-photos/{$user->id}", 'public');
        }

        $profile->update($data);

        // Keep users.name in sync with coordinator's full name
        $user->update(['name' => $data['full_name']]);

        AuditService::log('Profile', 'Profile Updated', "Coordinator '{$data['full_name']}' updated their profile", $user->id, 'User');

        return redirect()->route('profile.show')
            ->with('success', 'Profile updated successfully.');
    }

}
