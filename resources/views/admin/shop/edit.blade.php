@extends('admin.layouts.admin')

@section('content')
<h1 class="text-3xl font-bold mb-6">✏️ Edit Shop Item</h1>

<form action="{{ route('admin.shop.update', $shopItem->id) }}" method="POST"
      class="bg-white p-6 shadow rounded max-w-xl">
    @csrf
    @method('PUT')

    <label class="block mb-4">
        Item:
        <select name="item_id" class="border p-2 w-full rounded">
            @foreach($items as $i)
                <option value="{{ $i->id }}" {{ $i->id == $shopItem->item_id ? 'selected' : '' }}>
                    {{ $i->name }} ({{ $i->type }})
                </option>
            @endforeach
        </select>
    </label>

    <label class="block mb-4">
        Price:
        <input type="number" name="price" class="border p-2 w-full"
               value="{{ $shopItem->price }}" min="1" required>
    </label>

    <label class="flex items-center gap-2 mb-4">
        <input type="hidden" name="is_active" value="0">  {{-- ensures unchecked is submitted --}}
        <input type="checkbox" name="is_active" value="1" {{ $shopItem->is_active ? 'checked' : '' }}>
        Active in shop?
    </label>

    <button class="bg-green-600 text-white px-4 py-2 rounded">Update</button>
</form>
@endsection
