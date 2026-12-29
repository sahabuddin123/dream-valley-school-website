<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class LoginController extends Controller
{
    private const MAX_ATTEMPTS = 5;
    private const DECAY_SECONDS = 900; // 15 minutes lockout after 5 failed attempts

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function showLoginForm(Request $request)
    {
        $role = $request->query('role', 'admin');
        if (! in_array($role, ['admin', 'teacher', 'student', 'parent'], true)) {
            $role = 'admin';
        }
        return view('admin.auth.login-vali', ['role' => $role]);
    }

    public function login(Request $request)
    {
        $throttleKey = $this->throttleKey($request);

        if (RateLimiter::tooManyAttempts($throttleKey, self::MAX_ATTEMPTS)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $minutes = (int) ceil($seconds / 60);
            $waitText = $seconds >= 60 ? "{$minutes} minute(s)" : "{$seconds} second(s)";

            return back()->withErrors([
                'email' => "Too many failed login attempts. Please try again in {$waitText}.",
            ])->onlyInput('email');
        }

        $rules = [
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ];
        $messages = [];

        // Cloudflare Turnstile verification (preferred when configured)
        if (isTurnstileEnabled()) {
            $rules['cf-turnstile-response'] = ['required', 'string'];
            $messages['cf-turnstile-response.required'] = 'Please complete the Cloudflare security check.';
        } elseif (isCaptchaEnabled()) {
            $rules['g-recaptcha-response'] = 'required|captcha';
            $messages['g-recaptcha-response.required'] = 'Please verify the reCAPTCHA.';
            $messages['g-recaptcha-response.captcha'] = 'reCAPTCHA verification failed. Please try again.';
        }

        $request->validate($rules, $messages);

        if (isTurnstileEnabled() && ! verifyTurnstileToken($request->input('cf-turnstile-response'), $request->ip())) {
            RateLimiter::hit($throttleKey, self::DECAY_SECONDS);
            return back()->withErrors([
                'cf-turnstile-response' => 'Cloudflare Turnstile verification failed. Please try again.',
            ])->onlyInput('email');
        }

        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');
        $role = $request->input('role', 'admin');

        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();

            // Superadmins can always log in via the admin portal
            $authorized = $user->hasRole($role) || ($role === 'admin' && $user->hasRole('superadmin'));
            if (! $authorized) {
                Auth::logout();
                RateLimiter::hit($throttleKey, self::DECAY_SECONDS);
                return back()->withErrors([
                    'email' => 'The provided credentials do not match our records.',
                ])->onlyInput('email');
            }

            RateLimiter::clear($throttleKey);
            $request->session()->regenerate();

            return redirect()->intended(route('admin.dashboard'));
        }

        RateLimiter::hit($throttleKey, self::DECAY_SECONDS);
        $remaining = max(0, self::MAX_ATTEMPTS - RateLimiter::attempts($throttleKey));
        $suffix = $remaining > 0 ? " ({$remaining} attempt(s) remaining)" : ' Account temporarily locked for 15 minutes.';

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.' . $suffix,
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    protected function throttleKey(Request $request): string
    {
        return 'login:' . Str::transliterate(Str::lower(trim((string) $request->input('email')))) . '|' . $request->ip();
    }
}
