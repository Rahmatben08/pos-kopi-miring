<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function about()
    {
        return view('pages.public.about');
    }

    public function contact()
    {
        return view('pages.public.contact');
    }
}
