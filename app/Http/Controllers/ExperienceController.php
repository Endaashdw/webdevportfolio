<?php

namespace App\Http\Controllers;

use App\Models\Education;
use App\Models\Experience;
use Illuminate\Http\Request;

class ExperienceController extends Controller
{
    public function index()
    {
        $experiences = Experience::orderBy('sort_order')->get();
        $educations  = Education::orderBy('sort_order')->get();
        return view('pages.experience', compact('experiences', 'educations'));
    }
}