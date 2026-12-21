<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        return view('pages.about');
    }

    public function how(): View
    {
        return view('pages.how');
    }

    public function safety(): View
    {
        return view('pages.safety');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }
}
