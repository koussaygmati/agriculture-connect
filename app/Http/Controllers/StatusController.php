<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Status;
use Illuminate\Support\Facades\Auth;

class StatusController extends Controller
{
    // Afficher les statuts (GET /home)
    public function index()
    {
        $statuses = Status::with('user', 'applications.user')->latest()->get();
        return view('home', compact('statuses'));
    }

    // Créer un nouveau statut (POST /statuses)
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable',
            'category' => 'required|max:100'
        ]);

        Status::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'category' => $request->category,
        ]);

        return redirect()->route('home')->with('success', 'Statut partagé avec succès.');
    }
}
