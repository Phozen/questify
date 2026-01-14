@extends('layouts.questify-redesign')

@section('content')

<!-- Page Title -->
<div class="text-center mb-8">
    <h1 class="text-2xl sm:text-3xl text-yellow-400 mb-2 drop-shadow-lg">📋 QUEST BOARD</h1>
    <div class="h-1 w-32 mx-auto bg-gradient-to-r from-transparent via-yellow-400 to-transparent"></div>
</div>

{{-- Flash Messages --}}
@if(session('success'))
<div class="game-panel bg-green-100 border-green-600 p-4 mb-6 text-center">
    <span class="text-2xl">✅</span>
    <p class="text-green-800 text-sm text-smooth mt-2 font-bold">
        {{ session('success') }}
    </p>

    @if(session('reward_lines'))
        <div class="mt-2 text-sm text-green-800 space-y-1">
            @foreach(session('reward_lines') as $line)
                <div>{{ $line }}</div>
            @endforeach
        </div>
    @endif
</div>
@endif

@if(session('error'))
<div class="game-panel bg-red-100 border-red-600 p-4 mb-6 text-center">
    <span class="text-2xl">❌</span>
    <p class="text-red-800 text-sm text-smooth mt-2">{{ session('error') }}</p>
</div>
@endif

<div class="grid gap-6 lg:grid-cols-3">
    
    <!-- LEFT SIDEBAR -->
    <div class="lg:col-span-1 space-y-6">
        
        <!-- Check Overdue Button -->
        <div class="game-panel p-4">
            <form action="{{ route('tasks.checkOverdue') }}" method="POST">
                @csrf
                <button class="pixel-btn bg-red-600 hover:bg-red-700 text-white w-full py-3 text-xs">
                    ⚠️ CHECK OVERDUE
                </button>
            </form>
        </div>

        <!-- Create Quest Panel -->
        <div class="game-panel p-6">
            <div class="flex items-center space-x-2 mb-4">
                <span class="text-2xl">➕</span>
                <h2 class="text-sm text-yellow-600 font-bold">NEW QUEST</h2>
            </div>

            <form action="{{ route('tasks.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-bold mb-2 text-gray-700 text-smooth">QUEST NAME</label>
                    <input type="text" name="title" required
                           class="w-full pixel-border-sm px-3 py-2 text-sm text-smooth bg-white text-gray-800"
                           placeholder="Enter quest title">
                </div>

                <div>
                    <label class="block text-xs font-bold mb-2 text-gray-700 text-smooth">DIFFICULTY</label>
                    <select name="difficulty" class="w-full pixel-border-sm px-3 py-2 text-sm text-smooth bg-white text-gray-800">
                        <option value="Easy">🗡️ Easy</option>
                        <option value="Medium">⚔️ Medium</option>
                        <option value="Hard">💀 Hard</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold mb-2 text-gray-700 text-smooth">CATEGORY</label>
                    <select name="category_id" class="w-full pixel-border-sm px-3 py-2 text-sm text-smooth bg-white text-gray-800">
                        @foreach(\App\Models\Category::all() as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold mb-2 text-gray-700 text-smooth">DUE DATE</label>
                    <input type="date" name="due_date"
                           class="w-full pixel-border-sm px-3 py-2 text-sm text-smooth bg-white text-gray-800">
                </div>

                <div>
                    <label class="block text-xs font-bold mb-2 text-gray-700 text-smooth">DESCRIPTION</label>
                    <textarea name="description"
                        class="w-full pixel-border-sm px-3 py-2 text-sm text-smooth bg-white text-gray-800"
                        rows="3"
                        placeholder="Quest details..."></textarea>
                </div>

                <button type="submit"
                        class="pixel-btn bg-green-600 hover:bg-green-700 text-white w-full py-3 text-xs">
                    ⚔️ CREATE QUEST
                </button>
            </form>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="lg:col-span-2">
        
        <!-- Tabs -->
        <div class="flex gap-2 mb-6">
            <button onclick="showTab('pending')" id="tab-pending"
                class="pixel-btn px-3 py-2 text-xs bg-yellow-500">
                🕓 Pending
            </button>

            <button onclick="showTab('review')" id="tab-review"
                class="pixel-btn px-3 py-2 text-xs bg-gray-600">
                🔍 Under Review
            </button>

            <button onclick="showTab('completed')" id="tab-completed"
                class="pixel-btn px-3 py-2 text-xs bg-gray-600">
                ✔ Completed
            </button>
        </div>

        <!-- Task Counter -->
        <div class="game-panel p-4 mb-6 text-center">
            <span class="text-3xl">📜</span>

            @php
                $pending = $tasks->where('status', 'Pending');
                $review = $tasks->where('review_status', 'UnderReview');
                $completed = $tasks->where('status', 'Completed');
                $activeCount = $pending->count() + $review->count();
            @endphp

            <span class="text-2xl font-bold text-gray-800 ml-3">{{ $activeCount }}</span>
            <span class="text-sm text-gray-600 text-smooth ml-2">Active Quests</span>
        </div>

        <!-- Task Sections -->
        <div class="space-y-4">

            {{-- PENDING TASKS --}}
            <div id="section-pending">
                @forelse($pending as $task)
                    @include('questify.partials.task_card', ['task' => $task])
                @empty
                    <p class="text-sm text-gray-400">No pending tasks!</p>
                @endforelse
            </div>

            {{-- REVIEW TASKS --}}
            <div id="section-review" class="hidden">
                @forelse($review as $task)
                    @include('questify.partials.task_card', ['task' => $task])
                @empty
                    <p class="text-sm text-gray-400">No tasks under review!</p>
                @endforelse
            </div>

            {{-- COMPLETED TASKS --}}
            <div id="section-completed" class="hidden">
                @forelse($completed as $task)
                    @include('questify.partials.task_card', ['task' => $task])
                @empty
                    <p class="text-sm text-gray-400">No completed tasks yet!</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Simple Tab Script -->
<script>
    const tabs = ['pending', 'review', 'completed'];

    function showTab(tab) {
        tabs.forEach(t => {
            document.getElementById(`section-${t}`).classList.add('hidden');
            document.getElementById(`tab-${t}`).classList.remove('bg-yellow-500');
            document.getElementById(`tab-${t}`).classList.add('bg-gray-600');
        });

        document.getElementById(`section-${tab}`).classList.remove('hidden');
        document.getElementById(`tab-${tab}`).classList.add('bg-yellow-500');
        document.getElementById(`tab-${tab}`).classList.remove('bg-gray-600');
    }
</script>

@endsection
