@extends('admin.layouts.admin')

@section('content')
<h1 class="text-3xl font-bold mb-6">📑 Categories</h1>

<a href="{{ route('admin.categories.create') }}"
   class="bg-indigo-600 text-white px-4 py-2 rounded mb-4 inline-block">
    ➕ Add Category
</a>

@if(session('success'))
<div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>
@endif

@if(session('error'))
<div class="bg-red-100 text-red-800 p-3 rounded mb-4">{{ session('error') }}</div>
@endif

<table class="w-full bg-white shadow rounded">
    <thead class="bg-gray-200">
        <tr>
            <th class="p-3">ID</th>
            <th class="p-3">Name</th>
            <th class="p-3">Actions</th>
        </tr>
    </thead>

    <tbody>
        @foreach($categories as $cat)
        <tr class="border-b">
            <td class="p-3">{{ $cat->id }}</td>
            <td class="p-3">{{ $cat->name }}</td>

            <td class="p-3 flex gap-3">
                <a href="{{ route('admin.categories.edit', $cat->id) }}"
                   class="text-blue-600 hover:underline">Edit</a>

                <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST">
                    @csrf @method('DELETE')
                    <button class="text-red-600 hover:underline"
                            onclick="return confirm('Delete this category?');">
                        Delete
                    </button>
                </form>
            </td>

        </tr>
        @endforeach
    </tbody>
</table>
@endsection
