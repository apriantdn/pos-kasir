<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        return view('users.index', ['users' => User::orderBy('role')->orderBy('name')->get()]);
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'name' => 'required|string|max:100', 'email' => 'required|email|unique:users,email',
            'role' => 'required|in:admin,kasir', 'password' => 'required|string|min:6',
        ]);
        $data['password'] = Hash::make($data['password']);
        $data['is_active'] = $r->boolean('is_active');
        User::create($data);
        return back()->with('success', 'Pengguna ditambahkan.');
    }

    public function update(Request $r, User $user)
    {
        $data = $r->validate([
            'name' => 'required|string|max:100', 'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => 'required|in:admin,kasir', 'password' => 'nullable|string|min:6',
        ]);
        $data['is_active'] = $r->boolean('is_active');
        if ($user->id === auth()->id()) {
            $data['role'] = 'admin';
            $data['is_active'] = true; // cegah mengunci diri sendiri
        }
        $data['password'] = $data['password'] ? Hash::make($data['password']) : $user->password;
        $user->update($data);
        return back()->with('success', 'Pengguna diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }
        $user->delete();
        return back()->with('success', 'Pengguna dihapus.');
    }
}
