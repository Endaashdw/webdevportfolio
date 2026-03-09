<?php

namespace App\Http\Controllers;

use App\Models\Engine;
use App\Models\Profile;
use App\Models\ProfileChip;
use App\Models\Stat;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        $profile      = Profile::first();
        $engines      = Engine::orderBy('sort_order')->get();
        $stats        = Stat::orderBy('sort_order')->get();
        $profileChips = ProfileChip::orderBy('sort_order')->get();
        return view('pages.home', compact('profile', 'engines', 'stats', 'profileChips'));
    }
}

