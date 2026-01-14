@extends('admin.layouts.admin')

@section('content')
<h1 class="text-3xl font-bold mb-6">➕ Create Item</h1>

<form action="{{ route('admin.items.store') }}" method="POST"
      class="bg-white p-6 shadow rounded max-w-xl space-y-4">
    @csrf

    {{-- NAME --}}
    <label class="block">
        <span class="font-medium">Name:</span>
        <input type="text" name="name" class="border p-2 w-full rounded" required>
    </label>

    {{-- ICON SELECT --}}
    <label class="block">
        <span class="font-medium">Icon:</span>
        <div class="flex flex-wrap gap-3 text-3xl mt-1">
            @foreach(['🎩','👒','🧢','🎓','👑','👓','🕶️','❤️','✨'] as $icon)
                <label class="cursor-pointer">
                    <input type="radio" name="icon" value="{{ $icon }}" class="hidden peer">
                    <span class="px-2 py-1 border rounded peer-checked:bg-indigo-600 peer-checked:text-white">
                        {{ $icon }}
                    </span>
                </label>
            @endforeach
        </div>
    </label>

    {{-- TYPE SELECT --}}
    <label class="block">
        <span class="font-medium">Type:</span>
        <select name="type" id="itemType" class="border p-2 w-full rounded">
            <option value="hp_potion">HP Potion</option>
            <option value="xp_potion">XP Potion</option>
            <option value="cosmetic">Cosmetic</option>
        </select>
    </label>

    {{-- EFFECT VALUE (NUMERIC) --}}
    <label class="block" id="effectValueWrapper">
        <span class="font-medium">Effect Value:</span>
        <input type="number" name="effect_value" id="effectValueInput"
               class="border p-2 w-full rounded"
               placeholder="e.g. 20 for +20 HP or XP"
               min="1">
        <p class="text-xs text-gray-500 mt-1" id="effectHint">
            Amount of HP restored.
        </p>
    </label>

    {{-- EFFECT DESCRIPTION (AUTO FOR COSMETIC) --}}
    <input type="hidden" name="effect_description" id="effectDescriptionHidden" value="Restores HP">

    {{-- FLAVOR DESCRIPTION --}}
    <label class="block">
        <span class="font-medium">Description (optional):</span>
        <textarea name="description" class="border p-2 w-full rounded" rows="3"
                  placeholder="Flavor text or item notes..."></textarea>
    </label>

    <button class="bg-indigo-600 text-white px-4 py-2 rounded w-full sm:w-auto">
        Create
    </button>
</form>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const typeSelect = document.getElementById('itemType');
    const effectValueWrapper = document.getElementById('effectValueWrapper');
    const effectValueInput = document.getElementById('effectValueInput');
    const effectHint = document.getElementById('effectHint');
    const effectDescriptionHidden = document.getElementById('effectDescriptionHidden');

    function updateEffectFields() {
        const type = typeSelect.value;

        if (type === 'hp_potion') {
            effectValueWrapper.style.display = 'block';
            effectHint.textContent = 'Amount of HP restored.';
            effectDescriptionHidden.value = 'Restores HP';
        }
        else if (type === 'xp_potion') {
            effectValueWrapper.style.display = 'block';
            effectHint.textContent = 'Amount of XP gained.';
            effectDescriptionHidden.value = 'Grants XP';
        }
        else if (type === 'cosmetic') {
            effectValueWrapper.style.display = 'none';
            effectValueInput.value = '';
            effectDescriptionHidden.value = 'Changes appearance';
        }
    }

    typeSelect.addEventListener('change', updateEffectFields);
    updateEffectFields(); // initialize on load
});
</script>

@endsection
