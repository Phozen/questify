<?php

namespace App\Http\Controllers;

use App\Models\PenaltyLog;
use Illuminate\Support\Facades\Auth;

class UserPenaltyLogController extends Controller
{
    /**
     * Show all penalty logs for the logged-in user.
     */
    public function index()
    {
        $logs = PenaltyLog::with(['task'])
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('questify.penalties', compact('logs'));
    }
}
