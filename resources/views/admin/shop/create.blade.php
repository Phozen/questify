@extends('admin.layouts.admin')

@section('content')
<h1 class="text-3xl font-bold mb-6">➕ Add Shop Item</h1>

<form action="{{ route('admin.shop.store') }}" method="POST"
      class="bg-white p-6 shadow rounded max-w-xl">
    @csrf

    <label class="block mb-4">
        Select Item:
        <select name="item_id" class="border p-2 w-full rounded">
            @foreach($items as $i)
                <option value="{{ $i->id }}">{{ $i->name }} ({{ $i->type }})</option>
            @endforeach
        </select>
    </label>

    <label class="block mb-4">
        Price (coins):
        <input type="number" name="price" class="border p-2 w-full" required min="1">
    </label>

    <button class="bg-indigo-600 text-white px-4 py-2 rounded">Save</button>
</form>
@endsection
