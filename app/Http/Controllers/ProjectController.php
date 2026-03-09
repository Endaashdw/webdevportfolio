<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        // Featured projects → slider (ordered by sort_order)
        $featured = Project::where('is_featured', true)
                           ->orderBy('sort_order')
                           ->get();

        // All projects → grid below slider
        $projects = Project::orderBy('sort_order')->get();

        return view('pages.projects', compact('featured', 'projects'));
    }
}