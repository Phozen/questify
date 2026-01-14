@extends('admin.layouts.admin')

@section('content')

<h1 class="text-3xl font-bold mb-6">👥 Manage Users</h1>

<a href="{{ route('admin.users.create') }}"
   class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 mb-4 inline-block">
    ➕ Create User
</a>

{{-- Flash Messages --}}
@if(session('success'))
    <div class="bg-green-200 text-green-800 p-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="bg-red-200 text-red-800 p-3 rounded mb-4">
        {{ session('error') }}
    </div>
@endif



{{-- ============================================
     DESKTOP TABLE VIEW
============================================= --}}
<div class="hidden sm:block bg-white shadow rounded">
    <table class="w-full">
        <thead class="bg-gray-200">
            <tr>
                <th class="p-3 text-left">ID</th>
                <th class="p-3 text-left">Name</th>
                <th class="p-3 text-left">Email</th>
                <th class="p-3 text-left">Role</th>
                <th class="p-3 text-left">Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach($users as $u)
            <tr class="border-t">
                <td class="p-3">{{ $u->id }}</td>
                <td class="p-3">{{ $u->name }}</td>
                <td class="p-3">{{ $u->email }}</td>
                <td class="p-3">
                    @if($u->is_admin)
                        <span class="text-green-600 font-semibold">Admin</span>
                    @else
                        User
                    @endif
                </td>

                <td class="p-3 flex gap-3">
                    <a href="{{ route('admin.users.edit', $u->id) }}"
                       class="text-blue-600 hover:underline">Edit</a>

                    <!--
                    @if(auth()->id() !== $u->id)
                    <form action="{{ route('admin.users.destroy', $u->id) }}"
                          method="POST"
                          onsubmit="return confirm('Delete this user?')">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-600 hover:underline">Delete</button>
                    </form>
                    @endif
                    -->
                </td>

            </tr>
            @endforeach
        </tbody>
    </table>
</div>




{{-- ============================================
     MOBILE CARD VIEW
============================================= --}}
<div class="sm:hidden space-y-4">

    @foreach($users as $u)

    <div class="bg-white shadow rounded-lg p-4">

        {{-- Header --}}
        <div class="mb-3">
            <p class="text-xl font-bold">{{ $u->name }}</p>
            <p class="text-gray-500 text-sm">{{ $u->email }}</p>
        </div>

        {{-- Role --}}
        <div class="mb-3">
            @if($u->is_admin)
                <span class="px-3 py-1 bg-green-100 text-green-700 font-semibold rounded-full">
                    Admin
                </span>
            @else
                <span class="px-3 py-1 bg-gray-100 text-gray-600 rounded-full">
                    User
                </span>
            @endif
        </div>

        {{-- Actions --}}
        <div class="flex flex-col gap-2 mt-4">

            {{-- EDIT BUTTON --}}
            <a href="{{ route('admin.users.edit', $u->id) }}"
               class="w-full text-center bg-blue-600 text-white py-2 rounded-lg shadow hover:bg-blue-700">
                ✏️ Edit User
            </a>

            {{-- DELETE BUTTON --}}
            @if(auth()->id() !== $u->id)
            <form action="{{ route('admin.users.destroy', $u->id) }}"
                  method="POST"
                  onsubmit="return confirm('Delete this user?')">
                @csrf
                @method('DELETE')
                <button class="w-full bg-red-600 text-white py-2 rounded-lg shadow hover:bg-red-700">
                    🗑️ Delete User
                </button>
            </form>
            @endif

        </div>

    </div>

    @endforeach

</div>

@endsection
