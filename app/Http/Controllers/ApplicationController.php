<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Application;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'status_id' => 'required|exists:statuses,id',
            'message' => 'nullable|max:255',
        ]);

        Application::create([
            'status_id' => $request->status_id,
            'user_id' => Auth::id(),
            'message' => $request->message,
        ]);

        return redirect()->back()->with('success', 'Vous avez postulé pour ce statut.');
    }
}
