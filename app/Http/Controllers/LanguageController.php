<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class LanguageController extends Controller
{
    /**
     * Switch the application locale and persist it in the session.
     */
    public function switch(Request $request, string $locale)
    {
        $supported = ['en', 'id'];

        if (!in_array($locale, $supported)) {
            abort(400, 'Unsupported locale');
        }

        session(['locale' => $locale]);
        App::setLocale($locale);

        return redirect()->back()->withInput();
    }
}
