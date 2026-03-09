<?php

namespace App\Http\Controllers;

use App\Models\Me;
use App\Models\Skill;
use App\Models\Project;
use App\Models\TechStack;
use Illuminate\Http\Request;

class MeController extends Controller
{
    public function index()
    {
        $me = Me::all();
        $skills = Skill::with('techStacks')->get();
        $projects = Project::with('skills')->get();
        $techStacks = TechStack::all();
        return view('home', compact('me', 'skills', 'projects'));
    }
}
