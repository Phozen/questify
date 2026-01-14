@extends('admin.layout')

@section('content')
<h1 class="text-2xl font-bold mb-6">Reward Log #{{ $log->id }}</h1>

<div class="bg-white p-6 rounded shadow">
    <p><strong>User:</strong> {{ $log->user->name }}</p>
    <p><strong>Task:</strong> {{ $log->task->title ?? '—' }}</p>
    <p><strong>XP Gained:</strong> {{ $log->exp_gained }}</p>
    <p><strong>Coins Gained:</strong> {{ $log->coins_gained }}</p>
    <p><strong>Item:</strong> {{ $log->item->name ?? '—' }}</p>
    <p><strong>Date:</strong> {{ $log->created_at }}</p>
</div>

<a href="{{ route('admin.reward_logs.index') }}" class="mt-4 inline-block text-indigo-600 underline">← Back</a>
@endsection
