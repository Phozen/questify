@extends('layouts.questify-redesign')

@section('content')

<!-- Page Title -->
<div class="text-center mb-8">
    <h1 class="text-2xl sm:text-3xl text-yellow-400 mb-2 drop-shadow-lg">➕ CREATE NEW POST</h1>
    <div class="h-1 w-40 mx-auto bg-gradient-to-r from-transparent via-yellow-400 to-transparent"></div>
</div>

<div class="max-w-xl mx-auto">
    <div class="game-panel p-6">

        <form action="{{ route('forum.store') }}" method="POST" class="space-y-5">
            @csrf

            <!-- Title -->
            <div>
                <label class="block text-xs font-bold mb-2 text-gray-700 text-smooth">
                    TITLE
                </label>
                <input type="text" name="title" required
                       class="pixel-border-sm w-full px-3 py-2 text-sm bg-white text-smooth"
                       placeholder="Enter post title">
            </div>

            <!-- Body -->
            <div>
                <label class="block text-xs font-bold mb-2 text-gray-700 text-smooth">
                    BODY
                </label>
                <textarea name="body" rows="6" required
                          class="pixel-border-sm w-full px-3 py-2 text-sm bg-white text-smooth"
                          placeholder="Write your post..."></textarea>
            </div>

            <!-- Submit -->
            <div class="text-center">
                <button type="submit"
                        class="pixel-btn bg-green-600 hover:bg-green-700 text-white px-6 py-2 text-xs">
                    📢 POST
                </button>
            </div>

        </form>

    </div>
</div>

@endsection
