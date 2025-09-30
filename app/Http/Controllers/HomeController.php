<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Status;
use App\Models\Application;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $statuses = Status::with('user', 'applications')->orderBy('created_at','desc')->get();
        $user = Auth::user();
        return view('home', compact('statuses', 'user'));
    }
}
