<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function showLoginForm(Request $request)
    {
        $role = $request->query('role', 'admin');
        return view('admin.auth.login-vali', ['role' => $role]);
    }

    public function login(Request $request)
    {
        // Build validation rules based on captcha settings
        $rules = [
            'email' => ['required', 'email'],
            'password' => ['required'],
        ];

        $messages = [];

        // Add captcha validation only if enabled
        if (isCaptchaEnabled()) {
            $rules['g-recaptcha-response'] = 'required|captcha';
            $messages['g-recaptcha-response.required'] = 'Please verify the reCAPTCHA.';
            $messages['g-recaptcha-response.captcha'] = 'reCAPTCHA verification failed. Please try again.';
        }

        $credentials = $request->validate($rules, $messages);

        $remember = $request->boolean('remember');
        $role = $request->input('role', 'admin');

        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();
            
            // Check if user has the required role
            if (!$user->hasRole($role)) {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Your account is not authorized for ' . $role . ' access.',
                ])->onlyInput('email');
            }

            $request->session()->regenerate();

            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
