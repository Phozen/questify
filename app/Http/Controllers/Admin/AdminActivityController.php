<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RewardLog;
use App\Models\PenaltyLog;
use App\Models\User;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class AdminActivityController extends Controller
{
    public function index(Request $request)
    {
        $queryType   = $request->query('type', 'all');   // all | reward | penalty
        $userId      = $request->query('user_id');
        $categoryId  = $request->query('category_id');   // << NEW
        $dateFrom    = $request->query('date_from');
        $dateTo      = $request->query('date_to');

        /* ---------------------------------------------
         | REWARD LOGS
         |----------------------------------------------*/
        $rewardQuery = RewardLog::with(['user', 'task.category', 'item']);

        if ($userId) $rewardQuery->where('user_id', $userId);

        // CATEGORY FILTER → join task → category
        if ($categoryId) {
            $rewardQuery->whereHas('task', function ($q) use ($categoryId) {
                $q->where('category_id', $categoryId);
            });
        }

        if ($dateFrom) $rewardQuery->whereDate('created_at', '>=', $dateFrom);
        if ($dateTo)   $rewardQuery->whereDate('created_at', '<=', $dateTo);

        $rewardLogs = $rewardQuery->get()->map(function ($r) {
            return (object) [
                'id'         => "reward-{$r->id}",
                'type'       => 'reward',
                'subtype'    => $this->rewardType($r),
                'exp'        => $r->exp_gained,
                'coins'      => $r->coins_gained,
                'item'       => $r->item,
                'task'       => $r->task,
                'user'       => $r->user,
                'created_at' => $r->created_at,
            ];
        });

        /* ---------------------------------------------
         | PENALTY LOGS
         |----------------------------------------------*/
        $penaltyQuery = PenaltyLog::with(['user', 'task.category']);

        if ($userId) $penaltyQuery->where('user_id', $userId);

        // CATEGORY FILTER
        if ($categoryId) {
            $penaltyQuery->whereHas('task', function ($q) use ($categoryId) {
                $q->where('category_id', $categoryId);
            });
        }

        if ($dateFrom) $penaltyQuery->whereDate('created_at', '>=', $dateFrom);
        if ($dateTo)   $penaltyQuery->whereDate('created_at', '<=', $dateTo);

        $penaltyLogs = $penaltyQuery->get()->map(function ($p) {
            return (object) [
                'id'         => "penalty-{$p->id}",
                'type'       => 'penalty',
                'hp_lost'    => $p->hp_lost,
                'task'       => $p->task,
                'user'       => $p->user,
                'created_at' => $p->created_at,
            ];
        });

        // Type filter
        if ($queryType === 'reward') $penaltyLogs = collect([]);
        if ($queryType === 'penalty') $rewardLogs = collect([]);

        /* ---------------------------------------------
         | MERGE + SORT + PAGINATE
         |----------------------------------------------*/
        $combined = $rewardLogs
            ->concat($penaltyLogs)
            ->sortByDesc(fn($e) => $e->created_at)
            ->values();

        $perPage = 15;
        $page = $request->query('page', 1);

        $paginator = new LengthAwarePaginator(
            $combined->slice(($page - 1) * $perPage, $perPage)->all(),
            $combined->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('admin.activity.index', [
            'activities' => $paginator,
            'users'      => User::orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(), // <-- NEW
            'filters' => [
                'type'        => $queryType,
                'user_id'     => $userId,
                'category_id' => $categoryId,             // <-- NEW
                'date_from'   => $dateFrom,
                'date_to'     => $dateTo,
            ],
        ]);
    }

    private function rewardType($r)
    {
        if ($r->item) return 'item';
        if ($r->exp_gained > 0 && $r->coins_gained == 0) return 'xp';
        if ($r->coins_gained > 0 && $r->exp_gained == 0) return 'coins';
        return 'mixed';
    }
}
