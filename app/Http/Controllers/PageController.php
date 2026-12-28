<?php

namespace App\Http\Controllers;

use App\Models\Setting;

class PageController extends Controller
{
    public function home()
    {
        // rescue() keeps the home page working before the database is set up
        return view('public.home', ['setting' => rescue(fn () => Setting::first(), null, false)]);
    }
}
