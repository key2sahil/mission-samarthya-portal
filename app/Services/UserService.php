<?php

namespace App\Services;

use App\Models\User;
use App\Models\CoordinatorProfile;
use App\Services\AuditService;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserService
{
    /**
     * Create a new user.
     */
    public function create(array $data): User
    {
        return DB::transaction(function () use ($data) {

            // For center coordinators, derive username from the center code
            if ($data['role'] === 'center_coordinator' && ! empty($data['center_id'])) {
                $center = \App\Models\Center::findOrFail($data['center_id']);
                $data['username'] = strtolower($center->center_code);
            }

            // Ensure username uniqueness (append suffix if collision exists)
            if (! empty($data['username'])) {
                $base     = $data['username'];
                $suffix   = 1;
                $username = $base;
                while (User::where('username', $username)->exists()) {
                    $username = $base . $suffix++;
                }
                $data['username'] = $username;
            }

            $user = User::create([
                'name'                 => $data['name'],
                'username'             => $data['username'],
                'email'                => $data['email'] ?? null,
                'mobile'               => $data['mobile'] ?? null,
                'password'             => Hash::make($data['password']),
                'role'                 => $data['role'],
                'status'               => 'active',
                'must_change_password' => true,
                'profile_completed'    => $data['role'] === 'district_admin' ? true : false,
                'center_id'            => $data['center_id'] ?? null,
            ]);

            // If coordinator, create empty profile
            if ($user->role === 'center_coordinator') {
                CoordinatorProfile::create(['user_id' => $user->id]);

                // Assign coordinator to center
                if (! empty($data['center_id'])) {
                    \App\Models\Center::where('id', $data['center_id'])
                        ->update(['coordinator_id' => $user->id, 'updated_by' => auth()->id()]);
                }

                // Notify coordinator
                NotificationService::send(
                    $user->id,
                    'Welcome to Mission Samarthya Portal',
                    'Your account has been created. Please complete your profile to get started.',
                    'info',
                    'profile'
                );
            }

            AuditService::log(
                'User Management',
                'User Created',
                "Created user '{$user->name}' with role '{$user->getRoleLabel()}'",
                $user->id,
                'User'
            );

            return $user;
        });
    }


    /**
     * Update a user.
     */
    public function update(User $user, array $data): User
    {
        return DB::transaction(function () use ($user, $data) {
            $oldCenter = $user->center_id;

            $user->update([
                'name'      => $data['name'],
                'email'     => $data['email'] ?? null,
                'mobile'    => $data['mobile'] ?? null,
                'center_id' => $data['center_id'] ?? null,
            ]);

            // If coordinator's center changed
            if ($user->role === 'center_coordinator' && $oldCenter != ($data['center_id'] ?? null)) {
                // Remove from old center
                if ($oldCenter) {
                    \App\Models\Center::where('id', $oldCenter)
                        ->update(['coordinator_id' => null, 'updated_by' => auth()->id()]);
                }
                // Assign to new center
                if (! empty($data['center_id'])) {
                    \App\Models\Center::where('id', $data['center_id'])
                        ->update(['coordinator_id' => $user->id, 'updated_by' => auth()->id()]);
                }
            }

            AuditService::log(
                'User Management',
                'User Updated',
                "Updated user '{$user->name}'",
                $user->id,
                'User'
            );

            return $user->fresh();
        });
    }

    /**
     * Activate a user.
     */
    public function activate(User $user): void
    {
        if (auth()->check() && (int) $user->id === (int) auth()->id()) {
            throw new \InvalidArgumentException('You cannot activate your own account.');
        }

        $user->update(['status' => 'active']);

        NotificationService::send(
            $user->id,
            'Account Activated',
            'Your account has been activated by an administrator.',
            'success',
            'profile'
        );

        AuditService::log(
            'User Management',
            'User Activated',
            "Activated user '{$user->name}'",
            $user->id,
            'User'
        );
    }

    /**
     * Deactivate a user.
     */
    public function deactivate(User $user): void
    {
        if (auth()->check() && (int) $user->id === (int) auth()->id()) {
            throw new \InvalidArgumentException('You cannot deactivate your own account.');
        }

        $user->update(['status' => 'inactive']);

        NotificationService::send(
            $user->id,
            'Account Deactivated',
            'Your account has been deactivated by an administrator. You will not be able to log in.',
            'danger',
            'profile'
        );

        AuditService::log(
            'User Management',
            'User Deactivated',
            "Deactivated user '{$user->name}'",
            $user->id,
            'User'
        );
    }

    /**
     * Reset a user's password.
     */
    public function resetPassword(User $user, string $newPassword): void
    {
        $user->update([
            'password'             => Hash::make($newPassword),
            'must_change_password' => true,
        ]);

        NotificationService::send(
            $user->id,
            'Password Reset',
            'Your password was reset by an administrator. You must change it upon next login.',
            'warning',
            'security'
        );

        AuditService::log(
            'User Management',
            'Password Reset',
            "Reset password for user '{$user->name}'",
            $user->id,
            'User'
        );
    }

    /**
     * Replace a Center Coordinator (clear profile, keep historical records).
     */
    public function replaceCoordinator(User $user, array $newData): void
    {
        DB::transaction(function () use ($user, $newData) {
            // Deactivate the user
            $user->update(['status' => 'inactive']);

            // Clear profile (but keep historical record)
            if ($user->coordinatorProfile) {
                $user->coordinatorProfile->update([
                    'full_name'   => null,
                    'designation' => null,
                    'mobile'      => null,
                    'email'       => null,
                    'address'     => null,
                    'photograph'  => null,
                    'other_info'  => null,
                ]);
            }

            // Update credentials for new person
            $user->update([
                'name'                 => $newData['name'],
                'username'             => $newData['username'],
                'password'             => Hash::make($newData['password']),
                'status'               => 'active',
                'must_change_password' => true,
                'profile_completed'    => false,
            ]);

            AuditService::log(
                'User Management',
                'Coordinator Replaced',
                "Coordinator replaced at center ID {$user->center_id}. New user: '{$newData['name']}'",
                $user->id,
                'User'
            );
        });
    }

    /**
     * Permanently delete a user from the database.
     */
    public function permanentDelete(User $user): void
    {
        if (auth()->check() && (int) $user->id === (int) auth()->id()) {
            throw new \InvalidArgumentException('You cannot delete your own account.');
        }

        DB::transaction(function () use ($user) {
            $userName = $user->name;
            $userId   = $user->id;
            $userRole = $user->getRoleLabel();

            // Unassign coordinator from any center
            \App\Models\Center::where('coordinator_id', $userId)
                ->update(['coordinator_id' => null, 'updated_by' => auth()->id()]);

            // Delete coordinator profile & photograph if present
            if ($user->coordinatorProfile) {
                if ($user->coordinatorProfile->photograph && \Illuminate\Support\Facades\Storage::disk('public')->exists($user->coordinatorProfile->photograph)) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($user->coordinatorProfile->photograph);
                }
                $user->coordinatorProfile->delete();
            }

            // Delete notifications for this user
            \App\Models\Notification::where('user_id', $userId)->delete();

            // Permanently remove from database
            $user->delete();

            AuditService::log(
                'User Management',
                'User Permanently Deleted',
                "Permanently deleted user '{$userName}' ({$userRole})",
                $userId,
                'User'
            );
        });
    }
}
