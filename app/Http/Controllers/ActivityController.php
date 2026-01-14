<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RewardLog;
use App\Models\PenaltyLog;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;
use Illuminate\Pagination\LengthAwarePaginator;

class ActivityController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();

        // --- FILTERS ---
        $type = $request->query('type', 'all'); // all | reward | penalty
        $category = $request->query('category', 'all'); // all | habit | daily | todo
        $dateFrom = $request->query('date_from');
        $dateTo = $request->query('date_to');

        /* ------------------------------------------
         | Fetch Reward Logs
         |------------------------------------------ */
        $rewardQuery = RewardLog::with(['task.category', 'item'])
            ->where('user_id', $userId);

        // Filter by category through task
        if ($category !== 'all') {
            $rewardQuery->whereHas('task', function ($q) use ($category) {
                $q->where('category_id', $this->mapCategory($category));
            });
        }

        if ($dateFrom) $rewardQuery->whereDate('created_at', '>=', $dateFrom);
        if ($dateTo)   $rewardQuery->whereDate('created_at', '<=', $dateTo);

        // If filter: type = penalty → remove rewards
        if ($type === 'penalty') {
            $rewardLogs = collect([]);
        } else {
            $rewardLogs = $rewardQuery->get()->map(function ($r) {
                return (object) [
                    'id' => 'reward-' . $r->id,
                    'type' => 'reward',
                    'subtype' => $this->rewardType($r),
                    'exp' => $r->exp_gained,
                    'coins' => $r->coins_gained,
                    'item' => $r->item,
                    'task' => $r->task,
                    'created_at' => $r->created_at,
                ];
            });
        }

        /* ------------------------------------------
         | Fetch Penalty Logs
         |------------------------------------------ */
        $penaltyQuery = PenaltyLog::with(['task.category'])
            ->where('user_id', $userId);

        if ($category !== 'all') {
            $penaltyQuery->whereHas('task', function ($q) use ($category) {
                $q->where('category_id', $this->mapCategory($category));
            });
        }

        if ($dateFrom) $penaltyQuery->whereDate('created_at', '>=', $dateFrom);
        if ($dateTo)   $penaltyQuery->whereDate('created_at', '<=', $dateTo);

        // If filter: type = reward → remove penalties
        if ($type === 'reward') {
            $penaltyLogs = collect([]);
        } else {
            $penaltyLogs = $penaltyQuery->get()->map(function ($p) {
                return (object) [
                    'id' => 'penalty-' . $p->id,
                    'type' => 'penalty',
                    'hp_lost' => $p->hp_lost,
                    'task' => $p->task,
                    'created_at' => $p->created_at,
                ];
            });
        }

        /* ------------------------------------------
         | Merge & Sort
         |------------------------------------------ */
        $combined = $rewardLogs->concat($penaltyLogs)
            ->sortByDesc(fn ($e) => $e->created_at)
            ->values();

        /* ------------------------------------------
         | Manual Pagination
         |------------------------------------------ */
        $perPage = 10;
        $page = (int)$request->query('page', 1);
        $total = $combined->count();

        $pageItems = $combined->slice(($page - 1) * $perPage, $perPage)->all();

        $paginator = new LengthAwarePaginator(
            $pageItems,
            $total,
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('questify.activity', [
            'activities' => $paginator,
            'filters' => [
                'type' => $type,
                'category' => $category,
                'date_from' => $dateFrom,
                'date_to' => $dateTo,
            ],
        ]);
    }

    private function rewardType($r)
    {
        $hasItem  = $r->item_dropped !== null;
        $hasXp    = $r->exp_gained > 0;
        $hasCoins = $r->coins_gained > 0;

        // Mixed covers 2 or more reward types
        if (($hasItem + $hasXp + $hasCoins) > 1) {
            return 'mixed';
        }

        if ($hasItem)  return 'item';
        if ($hasXp)    return 'xp';
        if ($hasCoins) return 'coins';

        return 'none';
    }


    private function mapCategory($cat)
    {
        return match ($cat) {
            'habit' => 1,
            'daily' => 2,
            'todo' => 3,
            default => null,
        };
    }
}

