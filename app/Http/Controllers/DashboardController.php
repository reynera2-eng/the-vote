<?php

namespace App\Http\Controllers;

use App\Models\Poll;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $activePolls = Poll::where('status', 'active')->latest()->take(3)->get();
        $recentVotes = auth()->user()->votes()->with('poll')->latest()->take(3)->get();
        $myCreatedPolls = auth()->user()->polls()->latest()->take(3)->get();
        $totalPolls = Poll::count();
        $totalVotes = auth()->user()->votes()->count();

        return view('dashboard', compact('activePolls', 'recentVotes', 'myCreatedPolls', 'totalPolls', 'totalVotes'));
    }
}
