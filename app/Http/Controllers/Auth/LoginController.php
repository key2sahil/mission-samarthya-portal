<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\AuditService;
use App\Services\CaptchaService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class LoginController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    /**
     * Endpoint for rendering the visual Captcha image
     */
    public function getCaptchaImage(): Response
    {
        return CaptchaService::renderImage();
    }

    /**
     * Endpoint for retrieving audio spoken phrase of the current Captcha
     */
    public function getCaptchaAudio(): \Illuminate\Http\JsonResponse
    {
        return response()->json([
            'phrase' => CaptchaService::getAudioPhrase(),
        ]);
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
            'captcha'  => ['required', 'string'],
        ], [
            'captcha.required' => 'Please enter the security code (CAPTCHA).',
        ]);

        // Validate Captcha code
        if (! CaptchaService::verify($request->captcha)) {
            return back()
                ->withInput(['username' => $request->username, 'remember' => $request->boolean('remember')])
                ->withErrors(['captcha' => 'Invalid or expired security code (case-sensitive). Please try again.']);
        }

        $credentials = [
            'username' => $request->username,
            'password' => $request->password,
        ];

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withInput(['username' => $request->username])
                ->withErrors(['username' => 'Invalid username or password.']);
        }

        $user = Auth::user();

        // Check if user is active
        if ($user->status !== 'active' || $user->is_deleted) {
            Auth::logout();
            return back()->withErrors(['username' => 'Your account is inactive. Please contact the administrator.']);
        }

        // Update last login
        $user->update(['last_login_at' => now()]);

        AuditService::log('Authentication', 'Login', "User '{$user->name}' logged in");

        $request->session()->regenerate();

        // Redirect based on role and state
        if ($user->isCenterCoordinator() && ! $user->profile_completed) {
            return redirect()->route('profile.complete')
                ->with('info', 'Welcome! Please complete your profile to continue.');
        }

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request)
    {
        $user = Auth::user();

        if ($user) {
            AuditService::log('Authentication', 'Logout', "User '{$user->name}' logged out");
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'You have been logged out successfully.');
    }

    public function showChangePassword()
    {
        return view('auth.change-password');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
            'password'         => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()->symbols()],
        ]);

        $user = Auth::user();

        if (! Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->update([
            'password'             => Hash::make($request->password),
            'must_change_password' => false,
        ]);

        AuditService::log('Authentication', 'Password Changed', "User '{$user->name}' changed their password");

        return back()->with('success', 'Password changed successfully.');
    }
}
