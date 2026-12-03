<?php

namespace App\Http\Controllers\CoachingAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin;
use App\Services\CoachingSetupService;

class AuthController extends Controller
{
    public function showLogin()
    {
        CoachingSetupService::ensureSchema();

        if (Auth::check()) {
            $user = Auth::user();
            if ($user->isCoachingAdmin() && !$user->isSuperAdmin()) {
                return redirect()->route('coaching.dashboard');
            }
        }

        return view('coaching_admin.auth.login');
    }

    public function login(Request $request)
    {
        CoachingSetupService::ensureSchema();

        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string|min:6',
        ]);

        $credentials = [
            'email'    => trim($request->email),
            'password' => $request->password,
        ];

        $remember = $request->has('remember') && \Illuminate\Support\Facades\Schema::hasColumn('admins', 'remember_token');

        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();

            // Block Main Admin / Super Admin from coaching login
            if ($user->isSuperAdmin()) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return back()->withInput($request->only('email'))->with('error', 'Main Admin cannot login here. Only coaching institute email accounts can login to the Coaching Portal.');
            }

            // Must exclusively be a Coaching Admin
            if (!$user->isCoachingAdmin()) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return back()->withInput($request->only('email'))->with('error', 'Unauthorized! Only coaching institute email accounts can login to the Coaching Portal.');
            }

            // Status check
            if ($user->status != 1) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return back()->withInput($request->only('email'))->with('error', 'Your coaching admin account has been deactivated. Please contact the main administrator.');
            }

            // Coaching existence & status check
            if (!$user->coaching_id || !$user->coaching) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return back()->withInput($request->only('email'))->with('error', 'No coaching institute is linked to your account. Please contact the main administrator.');
            }

            if ($user->coaching->status == 0) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return back()->withInput($request->only('email'))->with('error', 'Your coaching institute is currently deactivated.');
            }

            $request->session()->regenerate();
            $coachingName = $user->coaching->coaching_name;

            return redirect()->route('coaching.dashboard')->with('success', "Welcome back! Logged in as {$coachingName} Administrator.");
        }

        return back()->withInput($request->only('email'))->with('error', 'Invalid email or password. Please verify your coaching credentials and try again.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('coaching.login')->with('success', 'You have been safely logged out of the coaching portal.');
    }
}
