@extends('admin.layouts.admin')

@section('content')
<h1 class="text-2xl font-bold mb-6">📜 Activity Logs</h1>

{{-- FILTERS --}}
<div class="mb-4 bg-white p-4 rounded shadow">
    <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4" action="{{ route('admin.activity.index') }}">

        {{-- TYPE --}}
        <div>
            <label class="block text-sm font-medium">Type</label>
            <select name="type" class="border rounded p-2 w-full">
                <option value="all"     @selected($filters['type']=='all')>All</option>
                <option value="reward"  @selected($filters['type']=='reward')>Rewards Only</option>
                <option value="penalty" @selected($filters['type']=='penalty')>Penalties Only</option>
            </select>
        </div>

        {{-- USER --}}
        <div>
            <label class="block text-sm font-medium">User</label>
            <select name="user_id" class="border rounded p-2 w-full">
                <option value="">All Users</option>
                @foreach($users as $u)
                    <option value="{{ $u->id }}" @selected($filters['user_id']==$u->id)>
                        {{ $u->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- CATEGORY --}}
        <div>
            <label class="block text-sm font-medium">Category</label>
            <select name="category_id" class="border rounded p-2 w-full">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected($filters['category_id']==$cat->id)>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- DATE FILTERS --}}
        <div>
            <label class="block text-sm font-medium">From</label>
            <input type="date" name="date_from" value="{{ $filters['date_from'] }}" class="border rounded p-2 w-full">
        </div>

        <div>
            <label class="block text-sm font-medium">To</label>
            <input type="date" name="date_to" value="{{ $filters['date_to'] }}" class="border rounded p-2 w-full">
        </div>

        <div class="col-span-1 md:col-span-4 flex justify-end">
            <button class="bg-indigo-600 text-white px-6 py-2 rounded">Apply Filters</button>
        </div>

    </form>
</div>

{{-- ==========================
     DESKTOP / TABLET: TABLE
   ========================== --}}
<div class="hidden sm:block bg-white shadow rounded-lg p-4">
    <table class="w-full text-left">
        <thead>
            <tr class="border-b">
                <th class="p-2">Type</th>
                <th class="p-2">User</th>
                <th class="p-2">Task</th>
                <th class="p-2">Details</th>
                <th class="p-2">Category</th>
                <th class="p-2">Date</th>
            </tr>
        </thead>

        <tbody>
            @forelse($activities as $act)
                <tr class="border-b">
                    <td class="p-2">
                        @if($act->type === 'reward')
                            🎁 Reward
                        @else
                            💀 Penalty
                        @endif
                    </td>

                    <td class="p-2">{{ $act->user->name }}</td>
                    <td class="p-2">{{ $act->task->title ?? '—' }}</td>

                    {{-- DETAILS --}}
                    <td class="p-2">
                        @if($act->type === 'reward')
                            @if($act->item)
                                Item: {{ $act->item->name }}<br>
                            @endif

                            @if($act->exp)
                                +{{ $act->exp }} XP<br>
                            @endif

                            @if($act->coins)
                                +{{ $act->coins }} coins
                            @endif

                        @else
                            -{{ $act->hp_lost }} HP
                        @endif
                    </td>

                    <td class="p-2">
                        {{ $act->task?->category?->name ?? '—' }}
                    </td>

                    <td class="p-2">
                        {{ $act->created_at->format('Y-m-d H:i') }}
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="p-4 text-center text-gray-500">No results.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">
        {{ $activities->links() }}
    </div>
</div>

{{-- ==========================
     MOBILE: CARD LIST
   ========================== --}}
<div class="sm:hidden space-y-4">
    @forelse($activities as $act)
        <div class="bg-white p-4 rounded shadow">
            <div class="flex items-start justify-between">
                <div class="flex items-start gap-3">
                    {{-- ICON --}}
                    <div class="text-2xl">
                        @if($act->type === 'reward')
                            <span class="text-green-600">🎁</span>
                        @else
                            <span class="text-red-600">💀</span>
                        @endif
                    </div>

                    <div>
                        {{-- MAIN DETAILS --}}
                        @if($act->type === 'reward')
                            <div class="font-semibold">
                                @if(isset($act->item) && $act->item)
                                    Received item: {{ $act->item->name }}
                                @elseif($act->exp && !$act->coins)
                                    +{{ $act->exp }} XP
                                @elseif($act->coins && !$act->exp)
                                    +{{ $act->coins }} coins
                                @else
                                    Reward
                                    @if($act->exp) +{{ $act->exp }} XP @endif
                                    @if($act->coins) +{{ $act->coins }} coins @endif
                                @endif
                            </div>
                        @else
                            <div class="font-semibold text-red-600">
                                Penalty: -{{ $act->hp_lost }} HP
                            </div>
                        @endif

                        {{-- Task --}}
                        @if($act->task)
                            <div class="text-sm text-gray-600 mt-1">
                                Task: "{{ \Illuminate\Support\Str::limit($act->task->title, 60) }}"
                            </div>
                        @endif

                        {{-- Category --}}
                        <div class="text-xs text-gray-500 mt-1">
                            Category: {{ $act->task?->category?->name ?? '—' }}
                        </div>

                        {{-- User --}}
                        <div class="text-xs text-gray-500 mt-1">
                            By: {{ $act->user->name }}
                        </div>
                    </div>
                </div>

                {{-- DATE --}}
                <div class="text-right text-xs text-gray-500">
                    {{ $act->created_at->diffForHumans() }}
                    <div class="text-xxs mt-1">
                        {{ $act->created_at->format('M d, Y H:i') }}
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="bg-white p-4 rounded shadow text-center text-gray-500">
            No results.
        </div>
    @endforelse

    <div>
        {{ $activities->links() }}
    </div>
</div>

@endsection
