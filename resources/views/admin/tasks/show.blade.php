@extends('admin.layouts.admin')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-6 rounded shadow">

    <h2 class="text-2xl font-bold mb-3">{{ $task->title }}</h2>

    <p><strong>User:</strong> {{ $task->user->name }}</p>
    <p><strong>Status:</strong> {{ $task->status }}</p>
    <p><strong>Review Status:</strong> {{ $task->review_status }}</p>
    <p><strong>Difficulty:</strong> {{ $task->difficulty }}</p>
    <p><strong>Category:</strong> {{ $task->category->name ?? 'N/A' }}</p>
    <p class="mb-3"><strong>Description:</strong> {{ $task->description }}</p>

    @if($task->proof_file)
        <p class="mt-4"><strong>Proof:</strong></p>
        <a href="{{ asset('storage/' . $task->proof_file) }}" target="_blank" class="text-blue-600 underline">
            View Attachment
        </a>
    @else
        <p class="text-gray-500 mt-3">No proof uploaded.</p>
    @endif

    <div class="mt-6 flex gap-3">
        @if($task->review_status !== 'Approved')
        <form action="{{ route('admin.tasks.review.approve', $task->id) }}" method="POST">
            @csrf
            <button class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                Approve
            </button>
        </form>
        @endif

        @if($task->review_status !== 'Rejected')
        <form action="{{ route('admin.tasks.review.reject', $task->id) }}" method="POST">
            @csrf
            <textarea name="review_notes" class="border p-2 rounded w-64" placeholder="Optional rejection notes"></textarea>
            <button class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                Reject
            </button>
        </form>
        @endif
    </div>

</div>
@endsection
