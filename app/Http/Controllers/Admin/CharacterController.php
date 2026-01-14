<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Character;
use App\Models\User;
use Illuminate\Http\Request;

class CharacterController extends Controller
{
    /**
     * List all characters.
     */
    public function index()
    {
        $characters = Character::with('user')->orderBy('id')->get();
        return view('admin.characters.index', compact('characters'));
    }

    /**
     * Edit character.
     */
    public function edit($id)
    {
        $character = Character::findOrFail($id);
        $users = User::all();

        return view('admin.characters.edit', compact('character', 'users'));
    }

    /**
     * Update character.
     */
    public function update(Request $request, $id)
    {
        $character = Character::findOrFail($id);

        $validated = $request->validate([
            'user_id'  => 'required|exists:users,id',
            'name'     => 'required|string|max:50',
            'level'    => 'required|integer|min:1',
            'exp'      => 'required|integer|min:0',
            'hp'       => 'required|integer|min:1',
            'coins'    => 'required|integer|min:0',
        ]);

        $character->update($validated);

        return redirect()->route('admin.characters.index')
            ->with('success', 'Character updated successfully.');
    }

    /**
     * Delete character.
     */
    public function destroy($id)
    {
        Character::findOrFail($id)->delete();

        return redirect()->route('admin.characters.index')
            ->with('success', 'Character deleted.');
    }
}
