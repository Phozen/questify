@extends('layouts.questify')

@section('content')
<h1 class="text-2xl font-bold mb-6 text-center">🎁 Reward Logs</h1>

{{-- Filters --}}
<div class="bg-white p-4 rounded shadow mb-6 max-w-4xl mx-auto">
    <form method="GET" action="{{ route('rewards.logs') }}" class="grid md:grid-cols-4 gap-3 items-end">
        <div>
            <label class="block text-sm font-medium">Type</label>
            <select name="type" class="w-full border rounded px-3 py-2">
                <option value="all" {{ ($filters['type'] ?? 'all') === 'all' ? 'selected' : '' }}>All</option>
                <option value="xp" {{ ($filters['type'] ?? '') === 'xp' ? 'selected' : '' }}>XP</option>
                <option value="coins" {{ ($filters['type'] ?? '') === 'coins' ? 'selected' : '' }}>Coins</option>
                <option value="item" {{ ($filters['type'] ?? '') === 'item' ? 'selected' : '' }}>Item Drops</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium">Date from</label>
            <input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}" class="w-full border rounded px-3 py-2">
        </div>

        <div>
            <label class="block text-sm font-medium">Date to</label>
            <input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}" class="w-full border rounded px-3 py-2">
        </div>

        <div>
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded w-full">
                Filter
            </button>
        </div>
    </form>

    {{-- Summary --}}
    <div class="mt-4 text-sm text-gray-700">
        <span class="mr-4"><strong>Total XP:</strong> {{ $summary['total_xp'] }}</span>
        <span class="mr-4"><strong>Total Coins:</strong> {{ $summary['total_coins'] }}</span>
        <span><strong>Items Dropped:</strong> {{ $summary['total_items'] }}</span>
    </div>
</div>

{{-- Logs table --}}
<div class="max-w-4xl mx-auto bg-white rounded shadow overflow-hidden">
    @if($logs->count() > 0)
        <table class="min-w-full">
            <thead class="bg-indigo-600 text-white text-left">
                <tr>
                    <th class="p-3">Date</th>
                    <th class="p-3">Task</th>
                    <th class="p-3">XP</th>
                    <th class="p-3">Coins</th>
                    <th class="p-3">Item Dropped</th>
                </tr>
            </thead>
            <tbody>
                @foreach($logs as $log)
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-3 text-sm text-gray-700">{{ $log->created_at->format('Y-m-d H:i') }}</td>
                    <td class="p-3 text-sm text-gray-800">
                        @if($log->task)
                            {{ $log->task->title }}
                        @else
                            <span class="text-gray-500">—</span>
                        @endif
                    </td>
                    <td class="p-3 text-sm text-green-600 font-medium">{{ $log->exp_gained }}</td>
                    <td class="p-3 text-sm text-yellow-700 font-medium">{{ $log->coins_gained }}</td>
                    <td class="p-3 text-sm">
                        @if($log->item)
                            {{ $log->item->name }}
                        @elseif($log->item_dropped)
                            <em>Item #{{ $log->item_dropped }}</em>
                        @else
                            <span class="text-gray-500">—</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Pagination --}}
        <div class="p-4">
            {{ $logs->links() }}
        </div>
    @else
        <div class="p-6 text-center text-gray-600">
            No rewards yet. Complete tasks to earn rewards and item drops!
        </div>
    @endif
</div>
@endsection
