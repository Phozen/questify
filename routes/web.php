<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\CharacterController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\RewardController;
use App\Http\Controllers\PenaltyController;
use App\Http\Controllers\ForumCommentController;
use App\Http\Controllers\ForumLikeController;
use App\Http\Controllers\ForumPostController;
use App\Http\Controllers\Admin\AdminTaskReviewController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 🏠 Home
Route::get('/', function () {
    return view('welcome');
});

// 🧭 Dashboard
Route::get('/dashboard', function () {
    $character = \App\Models\Character::where('user_id', Auth::id())->first();

    // ⭐ Upcoming Tasks (NOT completed)
    $upcomingTasks = \App\Models\Task::where('user_id', Auth::id())
        ->where('status', '!=', 'Completed') // FIXED
        ->where(function ($q) {
            $q->whereNull('due_date')
              ->orWhere('due_date', '>=', now()->toDateString());
        })
        ->with('category')
        ->orderByRaw('due_date IS NULL')
        ->orderBy('due_date', 'ASC')
        ->take(5)
        ->get();

    return view('questify.dashboard', compact('character', 'upcomingTasks'));
})->middleware(['auth', 'verified', 'require.character'])->name('dashboard');





/*
|--------------------------------------------------------------------------
| ADMIN ROUTES (Only admin users)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // 📌 Admin Dashboard
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        // 👤 User CRUD
        Route::resource('users', App\Http\Controllers\Admin\UserController::class);

        // 🧙 Character CRUD
        Route::resource('characters', App\Http\Controllers\Admin\CharacterController::class);

        // 🏪 Shop CRUD
        Route::resource('shop', App\Http\Controllers\Admin\ShopItemController::class);

        // 🎒 Item CRUD
        Route::resource('items', App\Http\Controllers\Admin\ItemController::class);

        // 🗂 Category CRUD
        Route::resource('categories', App\Http\Controllers\Admin\CategoryController::class);

        // 📜 Activity Logs (combined rewards + penalties)
        Route::get('/activity', [\App\Http\Controllers\Admin\AdminActivityController::class, 'index'])
            ->name('activity.index');


        // 🎁 Reward Logs
        Route::get('/reward-logs', [\App\Http\Controllers\Admin\RewardLogController::class, 'index'])
            ->name('reward_logs.index');
        Route::get('/reward-logs/{id}', [\App\Http\Controllers\Admin\RewardLogController::class, 'show'])
            ->name('reward_logs.show');

        // 🎒 Inventory Editor
        Route::resource('inventory', App\Http\Controllers\Admin\InventoryController::class);
    
        // 🏆 Leaderboard
        Route::get('/leaderboard', [\App\Http\Controllers\Admin\AdminLeaderboardController::class, 'index'])
            ->name('leaderboard.index');

        // 💬 Admin Forum
        Route::get('/forum', [\App\Http\Controllers\Admin\AdminForumController::class, 'index'])
            ->name('forum.index');

        // CREATE FIRST to avoid collision
        Route::get('/forum/create', [\App\Http\Controllers\Admin\AdminForumController::class, 'create'])
            ->name('forum.create');

        Route::post('/forum/store', [\App\Http\Controllers\Admin\AdminForumController::class, 'store'])
            ->name('forum.store');

        // SHOW POST
        Route::get('/forum/{id}', [\App\Http\Controllers\Admin\AdminForumController::class, 'show'])
            ->name('forum.show');

        // DELETE POST
        Route::delete('/forum/{id}', [\App\Http\Controllers\Admin\AdminForumController::class, 'deletePost'])
            ->name('forum.delete');

        // DELETE COMMENT
        Route::delete('/forum/comment/{id}', [\App\Http\Controllers\Admin\AdminForumController::class, 'deleteComment'])
            ->name('forum.comment.delete');


        Route::get('/tasks/index', [AdminTaskReviewController::class, 'index'])
            ->name('tasks.index');

        Route::get('/tasks/review/{id}', [AdminTaskReviewController::class, 'show'])
            ->name('tasks.review.show');

        Route::post('/tasks/review/{id}/approve', [AdminTaskReviewController::class, 'approve'])
            ->name('tasks.review.approve');

        Route::post('/tasks/review/{id}/reject', [AdminTaskReviewController::class, 'reject'])
            ->name('tasks.review.reject');



    
    });



/*
|--------------------------------------------------------------------------
| AUTHENTICATED USER ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // 👤 Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | CHARACTER
    |--------------------------------------------------------------------------
    */
    Route::get('/character', [CharacterController::class, 'index'])->name('character.show');
    Route::post('/character/create', [CharacterController::class, 'store'])->name('character.store');
    Route::post('/character/heal', [CharacterController::class, 'heal'])->name('character.heal');
    Route::post('/character/rest', [CharacterController::class, 'rest'])->name('character.rest');

});

Route::middleware('auth', 'require.character')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | TASKS
    |--------------------------------------------------------------------------
    */
    Route::get('/tasks', function () {
        $tasks = \App\Models\Task::where('user_id', Auth::id())
            ->with('category')
            ->get();

        return view('questify.tasks', compact('tasks'));
    })->name('tasks.index');

    Route::get('/tasks/{task}', [TaskController::class, 'show'])->name('tasks.show');
    Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::put('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');

    // ⭐ Task Actions
    Route::post('/tasks/{task}/complete', [TaskController::class, 'complete'])->name('tasks.complete');
    Route::post('/tasks/{task}/fail', [TaskController::class, 'fail'])->name('tasks.fail');
    Route::post('/tasks/check-overdue', [TaskController::class, 'checkOverdue'])
        ->name('tasks.checkOverdue');

    Route::post('/tasks/{task}/submit-proof', [TaskController::class, 'submitProof'])
    ->name('tasks.submitProof');




    /*
    |--------------------------------------------------------------------------
    | INVENTORY
    |--------------------------------------------------------------------------
    */
    Route::get('/inventory', function () {
        $inventory = \App\Models\Inventory::with('item')
            ->where('user_id', Auth::id())
            ->get();

        return view('questify.inventory', compact('inventory'));
    })->name('inventory.index');

    Route::post('/inventory/{id}/use', [InventoryController::class, 'useItem'])->name('inventory.use');
    Route::post('/inventory/{id}/equip', [InventoryController::class, 'toggleEquip'])->name('inventory.equip');


    /*
    |--------------------------------------------------------------------------
    | SHOP
    |--------------------------------------------------------------------------
    */
    Route::get('/shop', function () {
        $shopItems = \App\Models\ShopItem::with('item')
            ->where('is_active', 1)
            ->get();

        return view('questify.shop', compact('shopItems'));
    })->name('shop.index');


    Route::post('/shop/{id}/buy', [ShopController::class, 'purchase'])
        ->whereNumber('id')
        ->name('shop.purchase');


    /*
    |--------------------------------------------------------------------------
    | REWARDS + PENALTIES
    |--------------------------------------------------------------------------
    */

    // ⭐ User Reward Logs
    Route::get('/rewards/logs', [\App\Http\Controllers\RewardLogController::class, 'index'])
        ->name('rewards.logs');

    // ⭐ User Penalty Logs
    Route::get('/penalties/logs', [\App\Http\Controllers\UserPenaltyLogController::class, 'index'])
        ->name('penalties.logs');

    // Combined Activity / History page (user)
    Route::get('/activity', [App\Http\Controllers\ActivityController::class, 'index'])
        ->name('activity.history');


    Route::post('/rewards/drop', [RewardController::class, 'randomDrop'])->name('rewards.drop');
    Route::post('/rewards/xp', [RewardController::class, 'grantXp'])->name('rewards.xp');

    Route::post('/penalty', [PenaltyController::class, 'apply'])->name('penalty.apply');

    // 🏆 Leaderboard
    Route::get('/leaderboard', [App\Http\Controllers\LeaderboardController::class, 'index'])
    ->name('leaderboard.index');

    /*
    |--------------------------------------------------------------------------
    | FORUM
    |--------------------------------------------------------------------------
    */

    // Forum Home
    Route::get('/forum', [ForumPostController::class, 'index'])->name('forum.index');

    // Create Post
    Route::get('/forum/create', [ForumPostController::class, 'create'])->name('forum.create');
    Route::post('/forum', [ForumPostController::class, 'store'])->name('forum.store');

    // View Post + Comments
    Route::get('/forum/{post}', [ForumPostController::class, 'show'])->name('forum.show');

    // Comments
    Route::post('/forum/{post}/comment', [ForumCommentController::class, 'store'])->name('forum.comment');

    // Likes
    Route::post('/forum/{post}/like', [ForumLikeController::class, 'toggle'])->name('forum.like');

});


// 🪪 Auth routes
require __DIR__.'/auth.php';
