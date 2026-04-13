<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\About;
use App\Models\Skill;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Contact;

class PortfolioController extends Controller
{
    public function index()
    {
        $user = User::first();
        $about = About::first();
        $skills = Skill::all();
        $experiences = Experience::all();
        $projects = Project::all();
        $contacts = Contact::all();
        
        return view('index', compact(
            'user',
            'about',
            'skills',
            'experiences',
            'projects',
            'contacts'
        ));
    }
}