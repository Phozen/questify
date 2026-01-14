<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Character;

class AdminLeaderboardController extends Controller
{
    public function index()
    {
        $characters = Character::with('user')
            ->orderBy('level', 'DESC')
            ->orderBy('exp', 'DESC')
            ->orderBy('coins', 'DESC')
            ->get();

        foreach ($characters as $i => $c) {
            $c->rank = $i + 1;
        }

        return view('admin.leaderboard.index', compact('characters'));
    }
}
