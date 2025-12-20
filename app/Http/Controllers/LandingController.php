<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {

        $news = News::with(['user', 'newsCategory']) 
            ->where('status', 'published')     
            ->latest()
            ->paginate(9);

        return view('pages.landing', compact('news'));
    }
}
