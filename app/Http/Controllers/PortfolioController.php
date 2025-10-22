<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use Illuminate\Support\Facades\Mail;

class PortfolioController extends Controller
{
    public function home()
    {
        $projects = Project::latest()->take(6)->get();
        return view('home', compact('projects'));
    }

    public function about()
    {
        return view('about');
    }

    public function projects()
    {
        $projects = Project::latest()->paginate(9);
        return view('projects.index', compact('projects'));
    }

    public function show(Project $project)
    {
        return view('projects.show', compact('project'));
    }

    public function contact()
    {
        return view('contact');
    }

    public function sendContact(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email',
            'message' => 'required|string|min:10',
        ]);

        // Option A: envoyer un email (configure .env MAIL_*)
        // Mail::to('ton.email@example.com')->send(new \App\Mail\ContactMail($data));

        // Option B: stocker ou envoyer une notification — ici on renvoie juste un succès.
        return redirect()->route('contact')->with('success', 'Merci '.$data['name'].', votre message a été envoyé.');
    }
}
