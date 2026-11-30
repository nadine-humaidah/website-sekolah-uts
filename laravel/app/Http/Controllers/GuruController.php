<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GuruController extends Controller
{
    public function index()
    {
        $query = User::where('role', 'guru')->latest();
        if (request('search')) {
            $query->where(function ($search) {
                $search->where('name', 'like', '%' . request('search') . '%')
                    ->orWhere('email', 'like', '%' . request('search') . '%')
                    ->orWhere('nip', 'like', '%' . request('search') . '%');
            });
        }
        $guru = $query->paginate(10)->withQueryString();
        return view('guru.index', compact('guru'));
    }

    public function create()
    {
        return view('guru.form', ['title' => 'Tambah Guru', 'action' => route('admin.guru.store'), 'guru' => null]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'nip' => ['nullable', 'string', 'max:30', 'unique:users,nip'],
        ]);
        $data['role'] = 'guru';
        User::create($data);

        return redirect()->route('admin.guru.index')->with('success', 'Guru berhasil ditambahkan.');
    }

    public function edit(User $guru)
    {
        abort_unless($guru->role === 'guru', 404);
        return view('guru.form', ['title' => 'Edit Guru', 'action' => route('admin.guru.update', $guru), 'guru' => $guru]);
    }

    public function update(Request $request, User $guru)
    {
        abort_unless($guru->role === 'guru', 404);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($guru->id)],
            'password' => ['nullable', 'string', 'min:8'],
            'nip' => ['nullable', 'string', 'max:30', Rule::unique('users', 'nip')->ignore($guru->id)],
        ]);
        if (empty($data['password'])) {
            unset($data['password']);
        }
        $guru->update($data);

        return redirect()->route('admin.guru.index')->with('success', 'Guru berhasil diperbarui.');
    }

    public function destroy(User $guru)
    {
        abort_unless($guru->role === 'guru', 404);
        $guru->delete();
        return redirect()->route('admin.guru.index')->with('success', 'Guru berhasil dihapus.');
    }
}
