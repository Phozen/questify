@extends('admin.layouts.admin')

@section('content')
<h1 class="text-3xl font-bold mb-6">✏️ Edit Item</h1>

<form action="{{ route('admin.items.update', $item->id) }}" method="POST"
      class="bg-white p-6 shadow rounded max-w-xl">
    @csrf
    @method('PUT')

    {{-- NAME --}}
    <label class="block mb-4">
        Name:
        <input type="text" name="name"
               value="{{ $item->name }}"
               class="border p-2 w-full" required>
    </label>

    {{-- ICON SELECT --}}
    <label class="block mb-4">
        Icon:
        <div class="flex flex-wrap gap-3 text-3xl mt-1">
            @foreach(['🎩','👒','🧢','🎓','👑','👓','🕶️','❤️','✨'] as $icon)
                <label class="cursor-pointer">
                    <input type="radio" name="icon" value="{{ $icon }}"
                        class="hidden peer"
                        {{ $item->icon === $icon ? 'checked' : '' }}>
                    <span class="px-2 py-1 border rounded peer-checked:bg-indigo-600 peer-checked:text-white">
                        {{ $icon }}
                    </span>
                </label>
            @endforeach
        </div>
    </label>

    {{-- TYPE --}}
    <label class="block mb-4">
        Type:
        <select name="type" id="itemType" class="border p-2 w-full rounded">
            <option value="hp_potion" {{ $item->type=='hp_potion' ? 'selected' : '' }}>HP Potion</option>
            <option value="xp_potion" {{ $item->type=='xp_potion' ? 'selected' : '' }}>XP Potion</option>
            <option value="cosmetic" {{ $item->type=='cosmetic' ? 'selected' : '' }}>Cosmetic</option>
        </select>
    </label>

    {{-- EFFECT VALUE (for HP/XP potions) --}}
    <label class="block mb-4" id="effectValueWrapper">
        Effect Value:
        <input type="number" name="effect_value"
               id="effectValueInput"
               value="{{ $item->effect_value }}"
               min="1" max="999"
               class="border p-2 w-full">
    </label>

    {{-- EFFECT DESCRIPTION (auto for cosmetics) --}}
    <input type="hidden" name="effect_description"
           id="effectDescriptionInput"
           value="{{ $item->effect_description }}">

    {{-- DESCRIPTION --}}
    <label class="block mb-4">
        Description:
        <textarea name="description" class="border p-2 w-full" rows="3">{{ $item->description }}</textarea>
    </label>

    <button class="bg-green-600 text-white px-4 py-2 rounded">Update</button>
</form>


{{-- JAVASCRIPT HANDLING --}}
<script>
document.getElementById('itemType').addEventListener('change', function () {
    const type = this.value;
    const effectValueWrapper = document.getElementById('effectValueWrapper');
    const effectValueInput = document.getElementById('effectValueInput');
    const effectDescription = document.getElementById('effectDescriptionInput');

    if (type === 'cosmetic') {
        effectValueWrapper.style.display = 'none';
        effectValueInput.removeAttribute('required');
        effectDescription.value = 'Changes appearance';
    } else {
        effectValueWrapper.style.display = 'block';
        effectValueInput.setAttribute('required', true);
        effectDescription.value = '';
    }
});

// Run on initial load
document.getElementById('itemType').dispatchEvent(new Event('change'));
</script>

@endsection
