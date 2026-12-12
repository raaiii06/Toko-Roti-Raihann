<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit()
{
    $user = auth()->user();

    return view('profile.edit', compact('user'));
}

public function update(Request $request)
{
    $user = auth()->user();

    $data = $request->validate([
        'name'  => 'required|string|max:100',
        'email' => 'required|email|unique:users,email,' . $user->id,
    ]);

    $user->update($data);

    return redirect()->route('profile.edit')
        ->with('success', 'Profil berhasil diperbarui.');
}
}
