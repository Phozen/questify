@extends('admin.layouts.admin')

@section('content')
<h1 class="text-2xl font-bold mb-6">➕ Add Item to User</h1>

@if(session('error'))
    <div class="mb-4 bg-red-100 text-red-800 p-3 rounded">{{ session('error') }}</div>
@endif

<div class="bg-white p-6 rounded shadow max-w-lg">
    <form method="POST" action="{{ route('admin.inventory.store') }}">
        @csrf

        <div class="mb-4">
            <label class="block text-sm font-medium">User</label>
            <select name="user_id" class="border rounded p-2 w-full" required>
                <option value="">Select user</option>
                @foreach($users as $u)
                    <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium">Item</label>
            <select name="item_id" class="border rounded p-2 w-full" required>
                <option value="">Select item</option>
                @foreach($items as $it)
                    <option value="{{ $it->id }}">{{ $it->name }} — {{ $it->type }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium">Quantity</label>
            <input type="number" name="quantity" min="1" value="1" class="border rounded p-2 w-full" required>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('admin.inventory.index') }}" class="bg-gray-300 px-4 py-2 rounded">Back</a>
            <button class="bg-indigo-600 text-white px-4 py-2 rounded">Add Item</button>
        </div>
    </form>
</div>
@endsection
