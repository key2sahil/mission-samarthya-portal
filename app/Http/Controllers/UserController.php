<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\Center;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function __construct(protected UserService $userService) {}

    public function index(Request $request)
    {
        $query = User::with('center')
            ->where('is_deleted', 0)
            ->orderBy('role')
            ->orderBy('name');

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('username', 'like', "%{$request->search}%");
            });
        }

        $users = $query->paginate(10)->withQueryString();

        return view('users.index', compact('users'));
    }

    public function create()
    {
        $centers = Center::where('is_deleted', 0)->where('status', 'active')
            ->whereNull('coordinator_id')
            ->orderBy('center_name')
            ->get();

        return view('users.create', compact('centers'));
    }

    public function store(UserRequest $request)
    {
        $this->userService->create($request->validated());

        return redirect()->route('users.index')
            ->with('success', 'User created successfully.');
    }

    public function edit(User $user)
    {
        $centers = Center::where('is_deleted', 0)->where('status', 'active')->orderBy('center_name')->get();
        return view('users.edit', compact('user', 'centers'));
    }

    public function update(UserRequest $request, User $user)
    {
        $this->userService->update($user, $request->validated());

        return redirect()->route('users.index')
            ->with('success', 'User updated successfully.');
    }

    public function activate(User $user)
    {
        if ((int) $user->id === (int) auth()->id()) {
            return back()->with('error', 'You cannot activate your own account.');
        }

        $this->userService->activate($user);
        return back()->with('success', "User '{$user->name}' has been activated.");
    }

    public function deactivate(User $user)
    {
        if ((int) $user->id === (int) auth()->id()) {
            return back()->with('error', 'You cannot deactivate your own account.');
        }

        $this->userService->deactivate($user);
        return back()->with('success', "User '{$user->name}' has been deactivated.");
    }

    public function resetPassword(Request $request, User $user)
    {
        $request->validate([
            'new_password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()->symbols()],
        ]);

        $this->userService->resetPassword($user, $request->new_password);

        return back()->with('success', "Password for '{$user->name}' has been reset.");
    }

    public function show(User $user)
    {
        $user->load('center', 'coordinatorProfile');
        return view('users.show', compact('user'));
    }

    public function destroy(User $user)
    {
        if ((int) $user->id === (int) auth()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $name = $user->name;
        $this->userService->permanentDelete($user);

        return redirect()->route('users.index')
            ->with('success', "User '{$name}' has been permanently deleted from the database.");
    }
}
