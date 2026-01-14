@extends('admin.layouts.admin')

@section('content')
<h1 class="text-3xl font-bold mb-6">Task Review Panel</h1>

<form method="GET" class="mb-4">
    <select name="filter" class="border rounded p-2" onchange="this.form.submit()">
        <option value="all" {{ $filter=='all'?'selected':'' }}>All</option>
        <option value="UnderReview" {{ $filter=='UnderReview'?'selected':'' }}>Under Review</option>
        <option value="Approved" {{ $filter=='Approved'?'selected':'' }}>Approved</option>
        <option value="Rejected" {{ $filter=='Rejected'?'selected':'' }}>Rejected</option>
        <option value="Pending" {{ $filter=='Pending'?'selected':'' }}>Pending</option>
    </select>
</form>

@if($tasks->count())
<div class="overflow-x-auto">
    <table class="min-w-full text-left bg-white shadow rounded">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-3 whitespace-nowrap">Title</th>
                <th class="p-3 whitespace-nowrap">User</th>
                <th class="p-3 whitespace-nowrap">Status</th>
                <th class="p-3 whitespace-nowrap">Review</th>
                <th class="p-3 whitespace-nowrap">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tasks as $task)
            <tr class="border-b">
                <td class="p-3">{{ $task->title }}</td>
                <td class="p-3">{{ $task->user->name }}</td>
                <td class="p-3">{{ $task->status }}</td>
                <td class="p-3">{{ $task->review_status }}</td>
                <td class="p-3">
                    <a href="{{ route('admin.tasks.review.show', $task->id) }}" class="text-blue-600 hover:underline">
                        View
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>


<div class="mt-4">
    {{ $tasks->links() }}
</div>

@else
<p class="text-gray-500 mt-4">No tasks to review.</p>
@endif
@endsection
