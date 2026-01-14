<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RewardLog;
use App\Models\User;
use App\Models\Item;
use Illuminate\Http\Request;

class RewardLogController extends Controller
{
    public function index(Request $request)
    {
        // Filtering
        $query = RewardLog::with(['user', 'task', 'item']);

        if ($request->user_id) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->item_id) {
            $query->where('item_dropped', $request->item_id);
        }

        // Reward logs newest first
        $logs = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.reward_logs.index', [
            'logs' => $logs,
            'users' => User::all(),
            'items' => Item::all(),
        ]);
    }

    public function show($id)
    {
        $log = RewardLog::with(['user', 'task', 'item'])->findOrFail($id);
        return view('admin.reward_logs.show', compact('log'));
    }
}
