<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('username', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query
            ->orderBy('updated_at', 'desc')
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(5)
            ->withQueryString();

        return view('admin.pages.users', compact('users'));
    }

    public function create()
    {
        return redirect()->route('admin.users');
    }

    public function show($id)
    {
        return redirect()->route('admin.users');
    }

    public function edit($id)
    {
        return redirect()->route('admin.users');
    }

    public function store(Request $request)
    {
        $request->merge([
            'username' => trim((string) ($request->input('username') ?? $request->input('name') ?? '')),
        ]);

        $validated = $request->validate([
            'username' => ['required', 'string', 'max:255', 'unique:users,username'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username tersebut sudah terdaftar.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Email tersebut sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::create([
            'username' => $validated['username'],
            'email' => strtolower(trim($validated['email'])),
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()
            ->route('admin.users')
            ->with('success', "Akun pengguna {$user->username} berhasil ditambahkan!");
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->merge([
            'username' => trim((string) ($request->input('username') ?? $request->input('name') ?? '')),
        ]);

        $validated = $request->validate([
            'username' => ['required', 'string', 'max:255', Rule::unique('users', 'username')->ignore($user->id)],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username tersebut sudah digunakan akun lain.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Email tersebut sudah digunakan akun lain.',
            'password.min' => 'Password baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $user->username = $validated['username'];
        $user->email = strtolower(trim($validated['email']));

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->updated_at = now();
        $user->save();

        return redirect()
            ->route('admin.users')
            ->with('success', "Data pengguna {$user->username} berhasil diperbarui!");
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if ((int) $user->id === (int) Auth::id()) {
            return redirect()
                ->route('admin.users')
                ->with('error', 'Akun yang sedang digunakan untuk login tidak dapat dihapus.');
        }

        if (User::count() <= 1) {
            return redirect()
                ->route('admin.users')
                ->with('error', 'Minimal harus tersisa satu akun pengguna di sistem.');
        }

        $deletedUsername = $user->username;
        $user->delete();

        return redirect()
            ->route('admin.users')
            ->with('success', "Akun pengguna {$deletedUsername} berhasil dihapus!");
    }
}