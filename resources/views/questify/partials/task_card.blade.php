@php
    $isOverdue = $task->due_date &&
        $task->status !== 'Completed' &&
        now()->greaterThan($task->due_date);
@endphp

<div class="game-panel p-6 {{ $isOverdue ? 'border-red-600 bg-red-50' : '' }}">

    <!-- Quest Header -->
    <div class="flex items-start justify-between mb-4">
        <div class="flex items-center gap-3 flex-1">

            <!-- Difficulty Icon -->
            <div class="text-3xl">
                @if($task->difficulty === 'Hard')
                    💀
                @elseif($task->difficulty === 'Medium')
                    ⚔️
                @else
                    🗡️
                @endif
            </div>

            <div class="flex-1">
                <h3 class="font-bold text-gray-800 text-base sm:text-lg text-smooth mb-2">
                    {{ $task->title }}
                </h3>

                <!-- Badges -->
                <div class="flex flex-wrap gap-2 text-xs text-smooth">

                    <!-- Category -->
                    <span class="px-3 py-1 bg-indigo-100 text-indigo-700 rounded pixel-border-sm">
                        {{ $task->category->name ?? 'Quest' }}
                    </span>

                    <!-- Difficulty -->
                    <span class="px-3 py-1 rounded pixel-border-sm
                        @if($task->difficulty === 'Hard') bg-red-100 text-red-700
                        @elseif($task->difficulty === 'Medium') bg-yellow-100 text-yellow-700
                        @else bg-green-100 text-green-700
                        @endif">
                        {{ $task->difficulty }}
                    </span>

                    <!-- Status Badge -->
                    @if($task->status === 'Completed')
                        <span class="px-3 py-1 bg-green-100 text-green-700 rounded pixel-border-sm">
                            ✔ Completed
                        </span>
                    @elseif($task->status === 'Failed')
                        <span class="px-3 py-1 bg-red-100 text-red-700 rounded pixel-border-sm">
                            ❌ Failed
                        </span>
                    @else
                        <span class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded pixel-border-sm">
                            🕓 Pending
                        </span>
                    @endif

                    <!-- Review Status -->
                    @if($task->review_status === 'UnderReview')
                        <span class="px-3 py-1 bg-blue-100 text-blue-700 font-bold rounded pixel-border-sm">
                            🔍 Under Review
                        </span>
                    @elseif($task->review_status === 'Rejected')
                        <span class="px-3 py-1 bg-red-100 text-red-700 rounded pixel-border-sm">
                            ✖ Rejected
                        </span>
                    @elseif($task->review_status === 'Approved' && $task->status === 'Completed')
                        <span class="px-3 py-1 bg-green-100 text-green-700 rounded pixel-border-sm">
                            ✔ Approved
                        </span>
                    @endif

                </div>
            </div>
        </div>
    </div>

    <!-- Due Date -->
    @if($task->due_date)
        <div class="parchment pixel-border-sm p-3 mb-4">
            <div class="flex items-center justify-between text-sm text-smooth">
                <span class="text-gray-700">⏰ Due Date:</span>
                <span class="font-bold
                    @if($isOverdue) text-red-700
                    @else text-gray-800
                    @endif">
                    {{ \Carbon\Carbon::parse($task->due_date)->format('M d, Y') }}
                    @if($isOverdue)
                        <span class="ml-2">⚠ OVERDUE!</span>
                    @endif
                </span>
            </div>
        </div>
    @endif

    <!-- Action Buttons -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">

        {{-- Complete Button (Easy/Medium) --}}
        @if($task->status === 'Pending' && in_array($task->difficulty, ['Easy', 'Medium']))
            <form action="{{ route('tasks.complete', $task->id) }}" method="POST" class="sm:col-span-3">
                @csrf
                <button class="pixel-btn bg-green-600 hover:bg-green-700 text-white w-full py-2 text-xs">
                    ✅ COMPLETE & GET REWARDS
                </button>
            </form>
        @endif

        {{-- Submit Proof (Hard) --}}
        @if($task->status === 'Pending' && $task->difficulty === 'Hard' && $task->review_status === 'Pending')
            <div class="sm:col-span-3 space-y-2">
                <form action="{{ route('tasks.submitProof', $task->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="flex gap-2">
                        <input type="file" name="proof" required 
                               class="flex-1 pixel-border-sm px-2 py-2 text-xs text-smooth bg-white">
                        <button class="pixel-btn bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 text-xs whitespace-nowrap">
                            📂 SUBMIT PROOF
                        </button>
                    </div>
                </form>
            </div>
        @endif

        {{-- Fail Button --}}
        @if($task->status === 'Pending')
            <form action="{{ route('tasks.fail', $task->id) }}" method="POST">
                @csrf
                <button class="pixel-btn bg-red-600 hover:bg-red-700 text-white w-full py-2 text-xs">
                    ❌ FAIL
                </button>
            </form>
        @endif

        {{-- Delete Button --}}
        <form action="{{ route('tasks.destroy', $task->id) }}" method="POST">
            @csrf @method('DELETE')
            <button class="pixel-btn bg-gray-600 hover:bg-gray-700 text-white w-full py-2 text-xs">
                🗑 DELETE
            </button>
        </form>

    </div>

</div>
