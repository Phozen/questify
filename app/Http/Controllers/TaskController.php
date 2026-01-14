<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\Character;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    /**
     * Penalty values based on difficulty.
     */
    private $penalties = [
        'Easy' => 5,
        'Medium' => 10,
        'Hard' => 20,
    ];

    /**
     * Reward values based on difficulty.
     */
    private $rewards = [
        'Easy' => ['xp' => 10, 'coins' => 5],
        'Medium' => ['xp' => 25, 'coins' => 10],
        'Hard' => ['xp' => 50, 'coins' => 20],
    ];

    /**
     * Display all tasks for the logged-in user.
     */
    public function index()
    {
        $tasks = Task::with('category')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('questify.tasks', compact('tasks'));
    }

    /**
     * Store a new task.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'difficulty' => 'required|in:Easy,Medium,Hard',
            'due_date' => 'nullable|date',
        ]);

        $validated['user_id'] = Auth::id();
        Task::create($validated);

        return redirect()->route('tasks.index')->with('success', 'Task created successfully!');
    }

    /**
     * Update a task.
     */
    public function update(Request $request, Task $task)
    {
        if ($task->user_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'difficulty' => 'required|in:Easy,Medium,Hard',
            'due_date' => 'nullable|date',
            'status' => 'in:Pending,Completed,Failed'
        ]);

        $task->update($validated);

        return response()->json(['message' => 'Task updated successfully']);
    }

    /**
     * Delete a task.
     */
    public function destroy(Task $task)
    {
        if ($task->user_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $task->delete();

        return redirect()->back()->with('success', 'Task deleted successfully.');
    }

    /**
     * Complete a task
     * - Easy & Medium: Auto-complete and give rewards immediately
     * - Hard: Requires proof submission and admin approval
     */
    public function complete(Task $task)
    {
        if ($task->user_id !== Auth::id()) {
            if (!auth()->user()->is_admin) {
                return redirect()->back()->with('error', 'Unauthorized');
            }
        }

        if ($task->status === 'Completed') {
            return redirect()->back()->with('error', 'Task already completed.');
        }

        if ($task->difficulty === 'Hard') {
            return redirect()->back()->with('error', 'Hard tasks require proof submission. Please use the Submit Proof button.');
        }

        $task->update([
            'status' => 'Completed',
            'review_status' => 'Approved'
        ]);

        $item = $this->giveRewards($task);
        $reward = $this->rewards[$task->difficulty];

        // Flash messages
        $lines = [];
        $lines[] = "⭐ +{$reward['xp']} XP";
        $lines[] = "💰 +{$reward['coins']} Coins";

        if ($item) {
            $lines[] = "🎁 Item: {$item->name}";
        }

        session()->flash('success', "✅ Task Completed!");
        session()->flash('reward_lines', $lines);

        return redirect()->back();
    }



    /**
     * Manually fail a task.
     */
    public function fail(Task $task)
    {
        if ($task->user_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Unauthorized');
        }

        if ($task->status === 'Failed') {
            return redirect()->back()->with('error', 'Task already failed.');
        }

        $task->update(['status' => 'Failed']);

        $hpLoss = $this->penalties[$task->difficulty] ?? 5;

        // Apply penalty
        $penaltyController = app(\App\Http\Controllers\PenaltyController::class);
        $penaltyController->apply(new Request([
            'hp_lost' => $hpLoss,
            'task_id' => $task->id,
            'reason' => 'manual_fail',
        ]));

        return redirect()->back()->with('error', "❌ Task failed! Lost {$hpLoss} HP.");
    }

    /**
     * Automatically fail overdue tasks.
     */
    public function checkOverdue()
    {
        $tasks = Task::where('user_id', Auth::id())
            ->where('due_date', '<', now())
            ->where('status', 'Pending')
            ->get();

        if ($tasks->count() === 0) {
            return redirect()->back()->with('success', 'No overdue tasks.');
        }

        $penaltyController = app(\App\Http\Controllers\PenaltyController::class);

        foreach ($tasks as $task) {
            $task->update(['status' => 'Failed']);

            $hpLoss = $this->penalties[$task->difficulty] ?? 5;

            $penaltyController->apply(new Request([
                'hp_lost' => $hpLoss,
                'task_id' => $task->id,
                'reason' => 'overdue',
            ]));
        }

        return redirect()->back()->with('error', 'Some tasks were overdue and you received penalties.');
    }

    /**
     * Submit proof file for Hard tasks
     * Easy and Medium tasks don't need this
     */
    public function submitProof(Request $request, Task $task)
    {
        $request->validate([
            'proof' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120'
        ]);

        if ($task->user_id !== Auth::id()) {
            return back()->with('error', 'Unauthorized');
        }

        // Only Hard tasks need proof
        if ($task->difficulty !== 'Hard') {
            return back()->with('error', 'Only Hard tasks require proof submission. Use the "Complete" button instead.');
        }

        // Store file
        $path = $request->file('proof')->store('task_proofs', 'public');

        $task->update([
            'status' => 'Completed',
            'proof_file' => $path,
            'review_status' => 'UnderReview'
        ]);

        return back()->with('success', 'Hard task proof submitted! Waiting for admin review.');
    }

    /**
     * Give rewards to user for completing a task
     * Used for Easy/Medium auto-rewards and when admin approves Hard tasks
     */
    private function giveRewards(Task $task)
    {
        $user = $task->user;
        $character = Character::where('user_id', $user->id)->first();

        if (!$character) {
            return null;
        }

        $reward = $this->rewards[$task->difficulty];

        // Add XP & coins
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
            'user_id'      => $user->id,
            'task_id'      => $task->id,
            'exp_gained'   => $reward['xp'],
            'coins_gained' => $reward['coins'],
            'item_dropped' => $item ? $item->id : null,
        ]);

        return $item; // ⬅️ NOW RETURNS THE ITEM!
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
