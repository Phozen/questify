<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RewardLog;
use Illuminate\Support\Facades\Auth;

class RewardLogController extends Controller
{
    /**
     * Show user's reward logs with filters and pagination.
     *
     * Filters:
     *  - type: xp | coins | item | all
     *  - date_from, date_to (YYYY-MM-DD)
     */
    public function index(Request $request)
    {
        $userId = Auth::id();

        $query = RewardLog::with(['task', 'item'])
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc');

        // Type filter
        $type     = $request->query('type', 'all');
        if ($type === 'xp') {
            $query->where('exp_gained', '>', 0);
        } elseif ($type === 'coins') {
            $query->where('coins_gained', '>', 0);
        } elseif ($type === 'item') {
            $query->whereNotNull('item_dropped');
        }

        // Date filters
        $dateFrom = $request->query('date_from');
        $dateTo   = $request->query('date_to');

        if ($dateFrom) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }
        if ($dateTo) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        $perPage = 10;
        $logs    = $query->paginate($perPage)->withQueryString();

        // Build summary totals for the current filtered set (optional, small overhead)
        $summaryQuery = RewardLog::where('user_id', $userId);
        if ($type === 'xp') {
            $summaryQuery->where('exp_gained', '>', 0);
        } elseif ($type === 'coins') {
            $summaryQuery->where('coins_gained', '>', 0);
        } elseif ($type === 'item') {
            $summaryQuery->whereNotNull('item_dropped');
        }

        if ($dateFrom) {
            $summaryQuery->whereDate('created_at', '>=', $dateFrom);
        }
        if ($dateTo) {
            $summaryQuery->whereDate('created_at', '<=', $dateTo);
        }

        $summary = [
            'total_xp'    => $summaryQuery->sum('exp_gained'),
            'total_coins' => $summaryQuery->sum('coins_gained'),
            'total_items' => $summaryQuery->whereNotNull('item_dropped')->count(),
        ];

        return view('questify.reward_logs', [
            'logs'     => $logs,
            'summary'  => $summary,
            'filters'  => [
                'type'      => $type,
                'date_from' => $dateFrom,
                'date_to'   => $dateTo,
            ],
        ]);
    }
}
