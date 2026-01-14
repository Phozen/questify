@extends('admin.layouts.admin')

@section('content')
<h1 class="text-3xl font-bold mb-6">✏️ Edit Character</h1>

<form action="{{ route('admin.characters.update', $character->id) }}" method="POST"
      class="bg-white p-6 shadow rounded max-w-xl">
    @csrf
    @method('PUT')

    <label class="block mb-4">
        User:
        <select name="user_id" class="border p-2 w-full rounded">
            @foreach($users as $u)
                <option value="{{ $u->id }}" {{ $u->id == $character->user_id ? 'selected' : '' }}>
                    {{ $u->name }} ({{ $u->email }})
                </option>
            @endforeach
        </select>
    </label>

    <label class="block mb-4">
        Character Name:
        <input type="text" name="name" class="border p-2 w-full"
               value="{{ $character->name }}" required>
    </label>

    <label class="block mb-4">
        Level:
        <input type="number" name="level" class="border p-2 w-full"
               value="{{ $character->level }}" min="1" required>
    </label>

    <label class="block mb-4">
        XP:
        <input type="number" name="exp" class="border p-2 w-full"
               value="{{ $character->exp }}" min="0" required>
    </label>

    <label class="block mb-4">
        HP:
        <input type="number" name="hp" class="border p-2 w-full"
               value="{{ $character->hp }}" min="1" required>
    </label>

    <label class="block mb-4">
        Coins:
        <input type="number" name="coins" class="border p-2 w-full"
               value="{{ $character->coins }}" min="0" required>
    </label>

    <button class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
        Save Changes
    </button>
</form>
@endsection
