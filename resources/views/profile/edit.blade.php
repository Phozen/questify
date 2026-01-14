@extends('layouts.questify-redesign')

@section('content')

<div class="max-w-xl mx-auto">

    <!-- Section Header -->
    <div class="text-center mb-8">
        <h1 class="text-xl sm:text-2xl text-yellow-400 mb-2 drop-shadow-lg">👤 PROFILE</h1>
        <div class="h-1 w-24 mx-auto bg-gradient-to-r from-transparent via-yellow-400 to-transparent"></div>
        <p class="text-xs text-gray-300 text-smooth mt-2">Manage your hero identity</p>
    </div>

    <!-- FLASH MESSAGE -->
    @if (session('status') === 'profile-updated')
        <div class="pixel-border-sm bg-green-100 text-green-800 p-3 mb-6 text-center">
            <p class="text-xs text-smooth">Profile Updated Successfully!</p>
        </div>
    @endif

    <!-- ===== PROFILE FORM ===== -->
    <div class="game-panel p-6 mb-8">
        <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
            @csrf
            @method('PATCH')

            <!-- NAME -->
            <div>
                <label class="block text-xs font-bold mb-1 text-gray-700 text-smooth">🧙 USERNAME</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}"
                       class="pixel-input w-full px-3 py-2 text-sm text-smooth text-gray-900" required>
                @error('name')
                    <p class="text-red-600 text-xs mt-1 text-smooth">⚠️ {{ $message }}</p>
                @enderror
            </div>

            <!-- EMAIL -->
            <div>
                <label class="block text-xs font-bold mb-1 text-gray-700 text-smooth">📧 EMAIL</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}"
                       class="pixel-input w-full px-3 py-2 text-sm text-smooth text-gray-900" required>
                @error('email')
                    <p class="text-red-600 text-xs mt-1 text-smooth">⚠️ {{ $message }}</p>
                @enderror
            </div>

            <!-- SUBMIT -->
            <button type="submit" class="pixel-btn bg-green-600 hover:bg-green-700 text-white w-full py-3 text-xs">
                💾 SAVE CHANGES
            </button>
        </form>
    </div>

    <!-- ===== DELETE ACCOUNT SECTION ===== -->
    <div class="game-panel p-6">
        <div class="mb-3 text-center">
            <h2 class="text-sm text-red-600 mb-1">⚠️ DANGER ZONE</h2>
            <p class="text-xs text-gray-700 text-smooth">Delete your account permanently</p>
        </div>

        <!-- Delete Button Trigger -->
        <button onclick="document.getElementById('deleteModal').showModal()"
                class="pixel-btn bg-red-600 hover:bg-red-700 text-white w-full py-3 text-xs">
            ❌ DELETE ACCOUNT
        </button>
    </div>

</div>


<!-- DELETE ACCOUNT MODAL -->
<dialog id="deleteModal" class="rounded pixel-border bg-white p-6 w-80">

    <h3 class="text-sm font-bold text-red-600 mb-3">Are you absolutely sure?</h3>
    <p class="text-xs text-gray-700 mb-4 text-smooth">
        This action cannot be undone. All your data will be lost. 
        Enter your password to confirm.
    </p>

    <form method="POST" action="{{ route('profile.destroy') }}" class="space-y-3">
        @csrf
        @method('DELETE')

        <input type="password" name="password" placeholder="Password"
               class="pixel-input w-full px-3 py-2 text-sm text-smooth text-gray-900" required>

        @error('userDeletion.password')
            <p class="text-red-600 text-xs text-smooth">⚠️ {{ $message }}</p>
        @enderror

        <div class="flex gap-2 mt-4">
            <button type="submit" class="pixel-btn bg-red-600 hover:bg-red-700 text-white w-full py-2 text-xs">
                CONFIRM
            </button>
            <button type="button" onclick="document.getElementById('deleteModal').close()"
                    class="pixel-btn bg-gray-200 hover:bg-gray-300 text-black w-full py-2 text-xs">
                CANCEL
            </button>
        </div>
    </form>

</dialog>

@endsection
