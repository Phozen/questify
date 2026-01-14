@extends('layouts.questify')

@section('content')
<h1 class="text-2xl font-bold mb-6 text-center">💀 Penalty Logs</h1>

@if($logs->isEmpty())
    <p class="text-center text-gray-500">You have no penalty logs yet. Nice!</p>
@else
    <table class="min-w-full bg-white shadow rounded-lg">
        <thead>
            <tr class="bg-red-600 text-white text-left">
                <th class="p-3">Date</th>
                <th class="p-3">HP Lost</th>
                <th class="p-3">Reason</th>
                <th class="p-3">Task</th>
            </tr>
        </thead>
        <tbody>
            @foreach($logs as $log)
            <tr class="border-b hover:bg-gray-50">
                <td class="p-3">{{ $log->created_at->format('M d, Y H:i') }}</td>

                <td class="p-3 text-red-600 font-bold">
                    -{{ $log->hp_lost }} HP
                </td>

                <td class="p-3">
                    {{ $log->reason ?? 'Unknown' }}
                </td>

                <td class="p-3">
                    @if($log->task)
                        {{ $log->task->title }}
                    @else
                        <span class="text-gray-500">N/A</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endif
@endsection
