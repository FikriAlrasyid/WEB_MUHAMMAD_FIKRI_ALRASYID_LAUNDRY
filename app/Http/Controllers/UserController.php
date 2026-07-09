<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Database\UniqueConstraintViolationException;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('role', 'asc')->paginate(10);
        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $allowedRoles = auth()->user()->role === 'pimpinan' ? 'admin,operator,pimpinan' : 'admin,operator';

        $request->validate([
            'name'     => 'required|string|max:255|unique:users,name',
            'email'    => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:6',
            'role'     => 'required|in:' . $allowedRoles,
        ]);

        try {
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'role'     => $request->role,
                'password' => Hash::make($request->password),
            ]);

            \App\Helpers\LogHelper::write('create', 'users', $user->id, 'Menambahkan pengguna baru: ' . $user->name . ' (' . $user->role . ')');
            return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan!');
        } catch (UniqueConstraintViolationException $e) {
            return redirect()->back()->withInput()->with('error', 'Nama atau email pengguna sudah terdaftar dalam sistem.');
        }
    }

    public function edit(User $user)
    {
        // Enforce constraint: Admin cannot edit a user with 'pimpinan' role
        if (auth()->user()->role !== 'pimpinan' && $user->role === 'pimpinan') {
            return redirect()->route('users.index')->with('error', 'Anda tidak dapat mengubah akun Pimpinan.');
        }

        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        // Enforce constraint: Admin cannot update a user with 'pimpinan' role
        if (auth()->user()->role !== 'pimpinan' && $user->role === 'pimpinan') {
            return redirect()->route('users.index')->with('error', 'Anda tidak dapat mengubah akun Pimpinan.');
        }

        $allowedRoles = auth()->user()->role === 'pimpinan' ? 'admin,operator,pimpinan' : 'admin,operator';

        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'password' => 'nullable|string|min:6',
            'role'     => 'required|in:' . $allowedRoles,
        ]);

        try {
            $data = [
                'name'  => $request->name,
                'email' => $request->email,
                'role'  => $request->role,
            ];

            if ($request->filled('password')) {
                $data['password'] = Hash::make($request->password);
            }

            $user->update($data);
            \App\Helpers\LogHelper::write('update', 'users', $user->id, 'Memperbarui pengguna: ' . $user->name . ' (' . $user->role . ')');
            return redirect()->route('users.index')->with('success', 'User berhasil diperbarui!');
        } catch (UniqueConstraintViolationException $e) {
            return redirect()->back()->withInput()->with('error', 'Nama atau email sudah digunakan oleh pengguna lain.');
        }
    }

    public function destroy(User $user)
    {
        // Enforce constraint: Admin cannot delete a user with 'pimpinan' role, or themselves
        if (auth()->user()->role !== 'pimpinan' && $user->role === 'pimpinan') {
            return redirect()->route('users.index')->with('error', 'Anda tidak dapat menghapus akun Pimpinan.');
        }

        if ($user->id === auth()->id()) {
            return redirect()->route('users.index')->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $userName = $user->name;
        $userId   = $user->id;
        $userRole = $user->role;
        $user->delete();
        \App\Helpers\LogHelper::write('delete', 'users', $userId, 'Menghapus pengguna: ' . $userName . ' (' . $userRole . ')');

        return redirect()->route('users.index')->with('success', 'User berhasil dihapus!');
    }
}
