@extends('layouts.questify-redesign')

@section('content')

<!-- Page Title -->
<div class="text-center mb-8">
    <h1 class="text-2xl sm:text-3xl text-yellow-400 mb-2 drop-shadow-lg">📜 ACTIVITY HISTORY</h1>
    <div class="h-1 w-40 mx-auto bg-gradient-to-r from-transparent via-yellow-400 to-transparent"></div>
</div>

{{-- ================================
     FILTER PANEL
================================ --}}
<div class="max-w-4xl mx-auto mb-8">
    <div class="game-panel p-6">

        <form method="GET" action="{{ route('activity.history') }}" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">

            {{-- TYPE FILTER --}}
            <div class="flex flex-col text-smooth">
                <label class="text-xs font-bold mb-2 text-gray-700">TYPE</label>
                <select name="type" class="pixel-border-sm bg-white px-2 py-2 text-xs">
                    <option value="all"     {{ $filters['type']=='all' ? 'selected':'' }}>All</option>
                    <option value="reward"  {{ $filters['type']=='reward' ? 'selected':'' }}>Rewards Only</option>
                    <option value="penalty" {{ $filters['type']=='penalty' ? 'selected':'' }}>Penalties Only</option>
                </select>
            </div>

            {{-- CATEGORY FILTER --}}
            <div class="flex flex-col text-smooth">
                <label class="text-xs font-bold mb-2 text-gray-700">CATEGORY</label>
                <select name="category" class="pixel-border-sm bg-white px-2 py-2 text-xs">
                    <option value="all"   {{ $filters['category']=='all' ? 'selected':'' }}>All</option>
                    <option value="habit" {{ $filters['category']=='habit' ? 'selected':'' }}>Habit</option>
                    <option value="daily" {{ $filters['category']=='daily' ? 'selected':'' }}>Daily</option>
                    <option value="todo"  {{ $filters['category']=='todo' ? 'selected':'' }}>To-Do</option>
                </select>
            </div>

            {{-- DATE FROM --}}
            <div class="flex flex-col text-smooth">
                <label class="text-xs font-bold mb-2 text-gray-700">FROM</label>
                <input type="date" name="date_from"
                       value="{{ $filters['date_from'] }}"
                       class="pixel-border-sm bg-white px-2 py-2 text-xs">
            </div>

            {{-- DATE TO --}}
            <div class="flex flex-col text-smooth">
                <label class="text-xs font-bold mb-2 text-gray-700">TO</label>
                <input type="date" name="date_to"
                       value="{{ $filters['date_to'] }}"
                       class="pixel-border-sm bg-white px-2 py-2 text-xs">
            </div>

            {{-- BUTTON --}}
            <div class="sm:col-span-2 md:col-span-4 flex justify-end">
                <button class="pixel-btn bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 text-xs mt-2 sm:mt-0">
                    APPLY FILTERS
                </button>
            </div>
        </form>

    </div>
</div>

{{-- ================================
     ACTIVITY LIST
================================ --}}
@if ($activities->count() === 0)

    <div class="game-panel max-w-xl mx-auto p-8 text-center text-gray-700 text-smooth">
        <div class="text-5xl mb-3 opacity-50">📝</div>
        <p class="text-sm">No activity matches your filter.</p>
    </div>

@else

    <div class="max-w-3xl mx-auto space-y-4">

        @foreach($activities as $act)
        <div class="game-panel p-4">

            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-4">

                {{-- LEFT SECTION --}}
                <div class="flex items-start gap-3 text-smooth">

                    {{-- ICON --}}
                    <div class="text-2xl">
                        @if($act->type === 'reward')
                            <span class="text-green-600">🎁</span>
                        @else
                            <span class="text-red-600">💀</span>
                        @endif
                    </div>

                    {{-- DETAILS --}}
                    <div class="leading-tight text-sm">

                        {{-- MAIN DESCRIPTION --}}
                        @if($act->type === 'reward')
                            <div class="font-semibold text-green-700">

                                @if($act->subtype === 'item')
                                    🎁 Item: {{ $act->item?->name }}

                                @elseif($act->subtype === 'xp')
                                    ⭐ +{{ $act->exp }} XP

                                @elseif($act->subtype === 'coins')
                                    💰 +{{ $act->coins }} Coins

                                @elseif($act->subtype === 'mixed')
                                    Reward:
                                    @if($act->exp) ⭐ +{{ $act->exp }} XP @endif
                                    @if($act->coins) 💰 +{{ $act->coins }} Coins @endif
                                    @if($act->item) 🎁 {{ $act->item->name }} @endif

                                @else
                                    Reward received

                                @endif
                            </div>

                        @else
                            <div class="font-semibold text-red-700">
                                Penalty: -{{ $act->hp_lost }} HP
                            </div>
                        @endif

                        {{-- TASK TITLE --}}
                        @if($act->task)
                            <div class="text-xs text-gray-600 mt-1 break-words">
                                Task: "{{ $act->task->title }}"
                            </div>
                        @endif

                    </div>
                </div>

                {{-- RIGHT DATE --}}
                <div class="text-xs text-gray-600 text-right sm:min-w-[120px] leading-tight">
                    <div>{{ $act->created_at->diffForHumans() }}</div>
                    <div class="text-[10px] mt-1">
                        {{ $act->created_at->format('M d, Y H:i') }}
                    </div>
                </div>

            </div>

        </div>
        @endforeach

        <div class="mt-4 flex justify-center">
            {{ $activities->links() }}
        </div>

    </div>

@endif

@endsection
