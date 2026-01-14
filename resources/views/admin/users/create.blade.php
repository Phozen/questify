@extends('admin.layouts.admin')

@section('content')
<h1 class="text-2xl font-bold mb-6">➕ Create User</h1>

<form action="{{ route('admin.users.store') }}" method="POST" class="bg-white p-6 shadow rounded max-w-lg">
    @csrf

    <label class="block mb-3">
        Name:
        <input type="text" name="name" class="border p-2 w-full" required>
    </label>

    <label class="block mb-3">
        Email:
        <input type="email" name="email" class="border p-2 w-full" required>
    </label>

    <label class="block mb-3">
        Password:
        <input type="password" name="password" class="border p-2 w-full" required>
    </label>

    <label class="flex items-center gap-2 mb-4">
        <input type="hidden" name="is_admin" value="0">  <!-- ensures unchecked submits false -->
        <input type="checkbox" name="is_admin" value="1">
        <span>Make Admin</span>
    </label>

    <button class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
        Create User
    </button>
</form>
@endsection
