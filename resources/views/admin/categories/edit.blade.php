@extends('admin.layouts.admin')

@section('content')
<h1 class="text-3xl font-bold mb-6">✏️ Edit Category</h1>

<form action="{{ route('admin.categories.update', $category->id) }}" method="POST"
      class="bg-white p-6 shadow rounded max-w-xl">
    @csrf
    @method('PUT')

    <label class="block mb-4">
        Name:
        <input type="text" name="name" value="{{ $category->name }}" class="border p-2 w-full" required>
    </label>

    <button class="bg-green-600 text-white px-4 py-2 rounded">Update</button>
</form>
@endsection
