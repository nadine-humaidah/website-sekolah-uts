<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SiswaController extends Controller
{
    public function index()
    {
        $query = User::where('role', 'siswa')->latest();
        if (request('search')) {
            $query->where(function ($search) {
                $search->where('name', 'like', '%' . request('search') . '%')
                    ->orWhere('email', 'like', '%' . request('search') . '%');
            });
        }
        $siswa = $query->paginate(10)->withQueryString();
        $staffRoutes = auth()->user()->role === 'staff';

        return view('siswa.index', compact('siswa', 'staffRoutes'));
    }

    public function create()
    {
        $classrooms = Classroom::orderBy('name')->get();

        return view('siswa.form', [
            'title' => 'Tambah Siswa',
            'action' => route('admin.siswa.store'),
            'siswa' => null,
            'staffRoutes' => false,
            'classrooms' => $classrooms,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'nisn' => ['nullable', 'digits:10', 'unique:users,nisn'],
            'classroom_id' => ['nullable', 'exists:classrooms,id'],
        ]);
        $data['role'] = 'siswa';
        User::create($data);

        return redirect()->route('admin.siswa.index')->with('success', 'Siswa berhasil ditambahkan.');
    }

    public function edit(User $siswa)
    {
        abort_unless($siswa->role === 'siswa', 404);
        $staffRoutes = auth()->user()->role === 'staff';
        $action = route($staffRoutes ? 'staff.siswa.update' : 'admin.siswa.update', $siswa);
        $classrooms = Classroom::orderBy('name')->get();

        return view('siswa.form', compact('siswa', 'staffRoutes', 'action', 'classrooms') + ['title' => 'Edit Siswa']);
    }

    public function update(Request $request, User $siswa)
    {
        abort_unless($siswa->role === 'siswa', 404);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($siswa->id)],
            'password' => ['nullable', 'string', 'min:8'],
            'nisn' => ['nullable', 'digits:10', Rule::unique('users', 'nisn')->ignore($siswa->id)],
            'classroom_id' => ['nullable', 'exists:classrooms,id'],
        ]);
        if (auth()->user()->role === 'staff') {
            unset($data['password']);
        }
        if (empty($data['password'])) {
            unset($data['password']);
        }
        $siswa->update($data);

        $indexRoute = auth()->user()->role === 'staff' ? 'staff.siswa.index' : 'admin.siswa.index';

        return redirect()->route($indexRoute)->with('success', 'Siswa berhasil diperbarui.');
    }

    public function destroy(User $siswa)
    {
        abort_unless($siswa->role === 'siswa', 404);
        $siswa->delete();
        return redirect()->route('admin.siswa.index')->with('success', 'Siswa berhasil dihapus.');
    }
}
