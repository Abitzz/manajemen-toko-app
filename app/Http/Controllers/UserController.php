<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->get();
        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'username' => 'required|string|max:100|unique:users',
            'email'    => 'required|email|max:100|unique:users',
            'password' => 'required|min:6',
            'role'     => 'required|in:admin,staff,owner',
            'photo'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $photo = null;
        if ($request->hasFile('photo')) {
            $photo = $request->file('photo')->store('users', 'public');
        }

        User::create([
            'name'     => $request->name,
            'username' => $request->username,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
            'photo'    => $photo,
        ]);

        return redirect()->route('users.index')->with('success', 'User created');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name'     => 'required|max:100',
            'username' => 'required|max:100|unique:users,username,' . $id,
            'email'    => 'required|email|max:100|unique:users,email,' . $id,
            'role'     => 'required|in:admin,staff,owner',
            'photo'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $photo = $user->photo;

        if ($request->hasFile('photo')) {
            if ($photo) Storage::disk('public')->delete($photo);
            $photo = $request->file('photo')->store('users', 'public');
        }

        $user->update([
            'name'     => $request->name,
            'username' => $request->username,
            'email'    => $request->email,
            'role'     => $request->role,
            'photo'    => $photo,
        ]);

        return redirect()->route('users.index')->with('success', 'User updated');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        if ($user->photo) Storage::disk('public')->delete($user->photo);
        $user->delete();

        return redirect()->route('users.index')->with('success', 'User deleted');
    }
}
