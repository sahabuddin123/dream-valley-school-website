<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class LanguageController extends Controller
{
    public function switchLocale(Request $request, $locale)
    {
        if (! in_array($locale, ['en', 'bn'], true)) {
            abort(404);
        }

        session(['locale' => $locale]);

        // Prevent open redirect via spoofed Referer header: only redirect back to same host
        $referer = (string) $request->headers->get('referer', '');
        if ($referer !== '') {
            $parsed = parse_url($referer);
            if (is_array($parsed) && ($parsed['host'] ?? '') === $request->getHost()) {
                $path = $parsed['path'] ?? '/';
                $query = isset($parsed['query']) ? '?' . $parsed['query'] : '';
                if (str_starts_with($path, '/') && ! str_starts_with($path, '//')) {
                    return redirect()->to($path . $query);
                }
            }
        }

        return redirect()->route('home');
    }
}
