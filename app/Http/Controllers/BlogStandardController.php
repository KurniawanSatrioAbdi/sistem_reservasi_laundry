<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BlogStandardController extends Controller
{
    public function index()
    {
        return view('landing.blog-standard');
    }
}