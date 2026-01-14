@extends('admin.layouts.admin')

@section('content')

<h1 class="text-3xl font-bold mb-6">📦 Items</h1>

<a href="{{ route('admin.items.create') }}"
   class="bg-indigo-600 text-white px-4 py-2 rounded mb-4 inline-block">
    ➕ Add Item
</a>

@if(session('success'))
<div class="bg-green-100 text-green-800 p-3 rounded mb-4">
    {{ session('success') }}
</div>
@endif


{{-- ==========================
     DESKTOP TABLE VIEW
   ========================== --}}
<div class="hidden sm:block">
    <table class="w-full bg-white shadow rounded">
        <thead class="bg-gray-200">
            <tr>
                <th class="p-3">ID</th>
                <th class="p-3">Icon</th>
                <th class="p-3">Name</th>
                <th class="p-3">Type</th>
                <th class="p-3">Effect Value</th>
                <th class="p-3">Effect Description</th>
                <th class="p-3">Description</th>
                <th class="p-3">Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach($items as $i)
            <tr class="border-b">
                <td class="p-3">{{ $i->id }}</td>

                {{-- ICON --}}
                <td class="p-3 text-2xl">
                    {{ $i->icon ?? '—' }}
                </td>

                <td class="p-3">{{ $i->name }}</td>
                <td class="p-3">{{ ucfirst($i->type) }}</td>

                {{-- EFFECT VALUE --}}
                <td class="p-3">
                    @if($i->type === 'cosmetic')
                        —
                    @else
                        {{ $i->effect_value ?? '—' }}
                    @endif
                </td>

                {{-- EFFECT DESCRIPTION --}}
                <td class="p-3">
                    {{ $i->effect_description ?? '—' }}
                </td>

                {{-- DESCRIPTION --}}
                <td class="p-3">
                    {{ $i->description ? Str::limit($i->description, 40) : '—' }}
                </td>

                <td class="p-3 flex gap-3">
                    <a href="{{ route('admin.items.edit', $i->id) }}"
                       class="text-blue-600 hover:underline">Edit</a>

                    <form action="{{ route('admin.items.destroy', $i->id) }}"
                          method="POST"
                          onsubmit="return confirm('Delete this item?');">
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

    @foreach($items as $i)
    <div class="bg-white shadow rounded-lg p-4">

        {{-- HEADER --}}
        <div class="flex justify-between items-start mb-3">
            <div>
                <p class="text-lg font-bold">{{ $i->name }}</p>
                <p class="text-sm text-gray-500">Type: {{ ucfirst($i->type) }}</p>
            </div>

            <span class="text-xs text-gray-400">
                ID: {{ $i->id }}
            </span>
        </div>

        {{-- ICON --}}
        @if($i->icon)
            <div class="text-4xl mb-3">
                {{ $i->icon }}
            </div>
        @endif

        {{-- EFFECT VALUE --}}
        @if($i->type !== 'cosmetic')
        <div class="mb-3">
            <p class="text-gray-500 text-xs">EFFECT VALUE</p>
            <p class="font-semibold text-sm">
                {{ $i->effect_value ?? '—' }}
            </p>
        </div>
        @endif

        {{-- EFFECT DESCRIPTION --}}
        <div class="mb-3">
            <p class="text-gray-500 text-xs">EFFECT DESCRIPTION</p>
            <p class="font-semibold text-sm">
                {{ $i->effect_description ?? '—' }}
            </p>
        </div>

        {{-- DESCRIPTION --}}
        <div class="mb-4">
            <p class="text-gray-500 text-xs">DESCRIPTION</p>
            <p class="text-sm text-gray-700">
                {{ $i->description ? Str::limit($i->description, 80) : '—' }}
            </p>
        </div>

        {{-- ACTION BUTTONS --}}
        <div class="flex flex-col gap-3">

            <a href="{{ route('admin.items.edit', $i->id) }}"
               class="w-full text-center bg-blue-600 text-white py-2 rounded-lg shadow hover:bg-blue-700">
                ✏️ Edit
            </a>

            <form action="{{ route('admin.items.destroy', $i->id) }}"
                  method="POST"
                  onsubmit="return confirm('Delete this item?');"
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
