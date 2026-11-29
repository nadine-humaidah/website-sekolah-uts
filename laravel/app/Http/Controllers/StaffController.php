<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StaffController extends Controller
{
    public function index()
    {
        $query = User::where('role', 'staff')->latest();

        if (request('search')) {
            $query->where(function ($search) {
                $search->where('name', 'like', '%' . request('search') . '%')
                    ->orWhere('email', 'like', '%' . request('search') . '%');
            });
        }

        $staff = $query->paginate(10)->withQueryString();

        return view('staff.index', compact('staff'));
    }

    public function create()
    {
        return view('staff.form', [
            'title' => 'Tambah Akun Staf',
            'action' => route('admin.staff.store'),
            'staff' => null,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ]);
        $data['role'] = 'staff';

        User::create($data);

        return redirect()->route('admin.staff.index')->with('success', 'Akun staf berhasil ditambahkan.');
    }

    public function edit(User $staff)
    {
        abort_unless($staff->role === 'staff', 404);

        return view('staff.form', [
            'title' => 'Edit Akun Staf',
            'action' => route('admin.staff.update', $staff),
            'staff' => $staff,
        ]);
    }

    public function update(Request $request, User $staff)
    {
        abort_unless($staff->role === 'staff', 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($staff->id)],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $staff->update($data);

        return redirect()->route('admin.staff.index')->with('success', 'Akun staf berhasil diperbarui.');
    }

    public function destroy(User $staff)
    {
        abort_unless($staff->role === 'staff', 404);

        $staff->delete();

        return redirect()->route('admin.staff.index')->with('success', 'Akun staf berhasil dihapus.');
    }
}
