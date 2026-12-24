<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class LoyaltyPointController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $transactions = $user->pointTransactions()->with('order')->paginate(15);

        $totalEarned = (float) $user->pointTransactions()->where('type', 'earned')->sum('amount');
        $totalSpent = (float) $user->pointTransactions()->where('type', 'spent')->sum('amount');

        return view('points.index', compact('user', 'transactions', 'totalEarned', 'totalSpent'));
    }
}
