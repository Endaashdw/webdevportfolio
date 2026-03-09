<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use App\Models\SkillTag;
use Illuminate\Http\Request;

class SkillController extends Controller
{
    public function index()
    {
        $skillGroups = Skill::orderBy('sort_order')->get()
            ->groupBy('category')
            ->map(fn($skills, $cat) => (object)[
                'category' => $cat,
                'icon'     => $skills->first()->icon,
                'skills'   => $skills,
            ])->values();

        $tagGroups = SkillTag::orderBy('sort_order')->get()
            ->groupBy('group_title')
            ->map(fn($tags, $title) => (object)[
                'title' => $title,
                'tags'  => $tags->pluck('tag'),
            ])->values();

        return view('pages.skills', compact('skillGroups', 'tagGroups'));
    }
}