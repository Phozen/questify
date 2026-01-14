<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\Character;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminTaskReviewController extends Controller
{
    /**
     * Reward values based on difficulty.
     */
    private $rewards = [
        'Easy' => ['xp' => 10, 'coins' => 5],
        'Medium' => ['xp' => 25, 'coins' => 10],
        'Hard' => ['xp' => 50, 'coins' => 20],
    ];

    /**
     * List tasks that need admin attention
     * Now only Hard tasks need review
     */
    public function index(Request $request)
    {
        $filter = $request->query('filter', 'all');

        $query = Task::with('user')
            ->where('difficulty', 'Hard') // Only show Hard tasks
            ->orderByRaw("FIELD(review_status, 'UnderReview', 'Rejected', 'Approved', 'Pending')")
            ->orderBy('created_at', 'DESC');

        if ($filter !== 'all') {
            $query->where('review_status', $filter);
        }

        $tasks = $query->paginate(15);

        return view('admin.tasks.index', compact('tasks', 'filter'));
    }

    /**
     * Show task details
     */
    public function show($id)
    {
        $task = Task::with(['user', 'category'])->findOrFail($id);

        return view('admin.tasks.show', compact('task'));
    }

    /**
     * Approve a Hard task
     */
    public function approve($id)
    {
        $task = Task::findOrFail($id);

        // Only Hard tasks need approval
        if ($task->difficulty !== 'Hard') {
            return back()->with('error', 'Only Hard tasks need admin approval.');
        }

        // Only reward once
        if ($task->review_status === 'Approved') {
            return back()->with('success', 'Task already approved.');
        }

        $task->update([
            'review_status' => 'Approved',
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        // Give rewards
        $this->giveRewards($task);

        return redirect()
            ->route('admin.tasks.index')
            ->with('success', 'Hard task approved and rewards granted!');
    }

    /**
     * Reject a Hard task
     */
    public function reject(Request $request, $id)
    {
        $task = Task::findOrFail($id);

        $task->update([
            'status' => 'Failed', // Set to failed when rejected
            'review_status' => 'Rejected',
            'review_notes' => $request->review_notes,
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        // Apply penalty for rejected Hard task
        $hpLoss = 20; // Hard task penalty
        
        $penaltyController = app(\App\Http\Controllers\PenaltyController::class);
        $penaltyController->apply(new Request([
            'hp_lost' => $hpLoss,
            'task_id' => $task->id,
            'reason' => 'rejected_by_admin',
        ]));

        return redirect()
            ->route('admin.tasks.index')
            ->with('error', 'Task rejected. User received penalty.');
    }

    /**
     * Give rewards to user for completing a Hard task
     */
    private function giveRewards(Task $task)
    {
        $user = $task->user;
        $character = Character::where('user_id', $user->id)->first();

        if (!$character) {
            return;
        }

        $reward = $this->rewards[$task->difficulty];

        // Add XP and coins
        $character->increment('exp', $reward['xp']);
        $character->increment('coins', $reward['coins']);
        $character->refresh();

        // Check for level up
        $this->checkLevelUp($character);

        // Random item drop
        $item = \App\Models\Item::inRandomOrder()->first();
        if ($item) {
            \App\Models\Inventory::firstOrCreate(
                ['user_id' => $user->id, 'item_id' => $item->id],
                ['quantity' => 0, 'is_equipped' => false]
            )->increment('quantity');
        }

        // Log reward
        \App\Models\RewardLog::create([
            'user_id' => $user->id,
            'task_id' => $task->id,
            'exp_gained' => $reward['xp'],
            'coins_gained' => $reward['coins'],
            'item_dropped' => $item ? $item->id : null,
        ]);
    }

    /**
     * Check if character should level up
     */
    private function checkLevelUp(Character $character)
    {
        $xpNeeded = $character->level * 100;

        while ($character->exp >= $xpNeeded) {
            $character->exp -= $xpNeeded;
            $character->level += 1;
            
            // Increase max HP when leveling up
            $maxHp = 100 + (($character->level - 1) * 10);
            $character->hp = min($character->hp + 10, $maxHp); // Heal 10 HP on level up
            
            $character->save();
            
            $xpNeeded = $character->level * 100;
        }

        $character->save();
    }
}
