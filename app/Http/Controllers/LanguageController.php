<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class LanguageController extends Controller
{
    public function switchLocale($locale)
    {
        if (! in_array($locale, ['en', 'bn'])) {
            abort(404);
        }

        session(['locale' => $locale]);

        return redirect()->back();
    }
}
