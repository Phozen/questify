@extends('admin.layouts.admin')

@section('content')
<h1 class="text-3xl font-bold mb-6">➕ Create Forum Post</h1>

<form action="{{ route('admin.forum.store') }}" method="POST" class="bg-white p-6 rounded shadow max-w-xl">
    @csrf

    <label class="block mb-4">
        Title:
        <input type="text" name="title" class="border p-2 w-full" required>
    </label>

    <label class="block mb-4">
        Body:
        <textarea name="body" rows="6" class="border p-2 w-full" required></textarea>
    </label>

    <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded">
        Post
    </button>
</form>
@endsection
