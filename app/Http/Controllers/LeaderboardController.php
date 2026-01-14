<?php

namespace App\Http\Controllers;

use App\Models\Character;

class LeaderboardController extends Controller
{
        public function index()
    {
        $characters = Character::with('user')
            ->orderBy('level', 'DESC')
            ->orderBy('exp', 'DESC')
            ->get();

        // Assign ranks
        foreach ($characters as $i => $c) {
            $c->rank = $i + 1;
        }

        // Fetch current user's character
        $currentUserCharacter = Character::where('user_id', auth()->id())->first();

        // Assign the correct rank to user's character
        if ($currentUserCharacter) {
            $matched = $characters->firstWhere('id', $currentUserCharacter->id);
            if ($matched) {
                $currentUserCharacter->rank = $matched->rank;
            }
        }

        return view('questify.leaderboard', [
            'characters' => $characters,
            'currentUserCharacter' => $currentUserCharacter
        ]);
    }

}
