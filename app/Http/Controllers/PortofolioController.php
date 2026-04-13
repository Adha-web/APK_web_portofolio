<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\About;
use App\Models\Skill;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Contact;

class PortofolioController extends Controller
{
  public function home()
{
    $user = User::first();
    $about = About::first();
    $skills = Skill::all();
    $experiences = Experience::all();
    $projects = Project::all();
    $contacts = Contact::where('is_public', true)->get();

    return view('home', compact(
        'user',
        'about',
        'skills',
        'experiences',
        'projects',
        'contacts'
    ));
}

}
