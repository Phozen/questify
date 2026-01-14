@extends('admin.layouts.admin')

@section('content')

<h1 class="text-3xl font-bold mb-6">🧙 Manage Characters</h1>

@if(session('success'))
<div class="bg-green-100 text-green-800 p-3 rounded mb-4">
    {{ session('success') }}
</div>
@endif

{{-- ==========================
     DESKTOP / TABLE VIEW
   ========================== --}}
<div class="hidden sm:block">
    <table class="w-full bg-white shadow rounded">
        <thead class="bg-gray-200">
            <tr>
                <th class="p-3 text-left">ID</th>
                <th class="p-3 text-left">User</th>
                <th class="p-3 text-left">Name</th>
                <th class="p-3 text-left">Level</th>
                <th class="p-3 text-left">HP</th>
                <th class="p-3 text-left">Coins</th>
                <th class="p-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($characters as $c)
            <tr class="border-b">
                <td class="p-3">{{ $c->id }}</td>
                <td class="p-3">{{ $c->user->name ?? 'N/A' }}</td>
                <td class="p-3">{{ $c->name }}</td>
                <td class="p-3">{{ $c->level }}</td>
                <td class="p-3">{{ $c->hp }}</td>
                <td class="p-3">{{ $c->coins }}</td>

                <td class="p-3 flex gap-3">
                    <a href="{{ route('admin.characters.edit', $c->id) }}" class="text-blue-600 hover:underline">
                        Edit
                    </a>

                    <form action="{{ route('admin.characters.destroy', $c->id) }}"
                          method="POST"
                          onsubmit="return confirm('Delete this character?');">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-600 hover:underline">Delete</button>
                    </form>
                </td>

            </tr>
            @endforeach
        </tbody>
    </table>
</div>



{{-- ==========================
     MOBILE CARD VIEW
   ========================== --}}
<div class="sm:hidden space-y-4">
    @foreach($characters as $c)
    <div class="bg-white shadow rounded-lg p-4">

        {{-- HEADER: Character + User --}}
        <div class="flex justify-between items-center mb-3">

            <div>
                <p class="font-bold text-lg">{{ $c->name }}</p>
                <p class="text-sm text-gray-500">
                    👤 {{ $c->user->name ?? 'N/A' }}
                </p>
            </div>

            <div class="text-xs text-gray-500">
                ID: {{ $c->id }}
            </div>
        </div>

        {{-- STATS GRID --}}
        <div class="grid grid-cols-2 gap-3 text-sm mb-4">

            <div class="bg-indigo-50 p-3 rounded-lg text-center shadow-sm">
                <p class="text-gray-500 text-xs">LEVEL</p>
                <p class="font-bold text-lg">{{ $c->level }}</p>
            </div>

            <div class="bg-indigo-50 p-3 rounded-lg text-center shadow-sm">
                <p class="text-gray-500 text-xs">HP</p>
                <p class="font-bold text-lg">{{ $c->hp }}</p>
            </div>

            <div class="bg-indigo-50 p-3 rounded-lg text-center shadow-sm">
                <p class="text-gray-500 text-xs">COINS</p>
                <p class="font-bold text-lg">💰 {{ $c->coins }}</p>
            </div>

            <div class="bg-indigo-50 p-3 rounded-lg text-center shadow-sm">
                <p class="text-gray-500 text-xs">USER ID</p>
                <p class="font-bold text-lg">{{ $c->user_id }}</p>
            </div>
        </div>

        {{-- ACTION BUTTONS --}}
        <div class="flex flex-col sm:flex-row sm:justify-end gap-3">

            <a href="{{ route('admin.characters.edit', $c->id) }}"
                class="w-full text-center bg-blue-600 text-white py-2 rounded-lg shadow hover:bg-blue-700">
                ✏️ Edit
            </a>

            <form action="{{ route('admin.characters.destroy', $c->id) }}"
                  method="POST"
                  onsubmit="return confirm('Delete this character?');"
                  class="w-full">
                @csrf
                @method('DELETE')
                <button class="w-full bg-red-600 text-white py-2 rounded-lg shadow hover:bg-red-700">
                    🗑️ Delete
                </button>
            </form>

        </div>

    </div>
    @endforeach
</div>

@endsection
