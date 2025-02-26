<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageRender extends Controller
{
    //
    public function index($page)
    {
        return view('pages.'.$page);
    }
}
