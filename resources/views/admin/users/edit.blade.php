@extends('admin.layouts.admin')

@section('content')
<h1 class="text-2xl font-bold mb-6">✏️ Edit User</h1>

<form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="bg-white p-6 shadow rounded max-w-lg">
    @csrf
    @method('PUT')

    <label class="block mb-3">
        Name:
        <input type="text" name="name" class="border p-2 w-full" value="{{ $user->name }}" required>
    </label>

    <label class="block mb-3">
        Email:
        <input type="email" name="email" class="border p-2 w-full" value="{{ $user->email }}" required>
    </label>

    <label class="block mb-3">
        New Password (optional):
        <input type="password" name="password" class="border p-2 w-full">
    </label>

    <label class="flex items-center gap-2 mb-4">
        <input type="hidden" name="is_admin" value="0"> <!-- ensures unchecked is submitted -->
        <input type="checkbox" name="is_admin" value="1" {{ $user->is_admin ? 'checked' : '' }}>
        <span>Admin Account</span>
    </label>

    <button class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
        Save Changes
    </button>
</form>
@endsection
