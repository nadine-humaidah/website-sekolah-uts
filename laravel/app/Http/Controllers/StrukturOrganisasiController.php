<?php

namespace App\Http\Controllers;

use App\Models\StrukturOrganisasi;
use Illuminate\Http\Request;

class StrukturOrganisasiController extends Controller
{
    public function index()
    {
        $strukturOrganisasi = StrukturOrganisasi::orderBy('tingkat')
            ->orderBy('urutan')
            ->orderBy('id')
            ->paginate(20);

        $staffRoutes = auth()->user()->role === 'staff';

        return view('struktur-organisasi.index', compact('strukturOrganisasi', 'staffRoutes'));
    }

    public function create()
    {
        return view('struktur-organisasi.form', [
            'title' => 'Tambah Struktur Organisasi',
            'action' => route('admin.struktur-organisasi.store'),
            'strukturOrganisasi' => null,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'jabatan' => ['required', 'string', 'max:255'],
            'nama' => ['required', 'string', 'max:255'],
            'urutan' => ['nullable', 'integer', 'min:1'],
            'tingkat' => ['required', 'integer', 'between:1,7'],
        ]);
        $data['urutan'] = $data['urutan'] ?? ((int) StrukturOrganisasi::max('urutan') + 1);

        StrukturOrganisasi::create($data);

        return redirect()->route('admin.struktur-organisasi.index')
            ->with('success', 'Data struktur organisasi berhasil ditambahkan.');
    }

    public function edit(StrukturOrganisasi $strukturOrganisasi)
    {
        $staffRoutes = auth()->user()->role === 'staff';
        $prefix = $staffRoutes ? 'staff' : 'admin';

        return view('struktur-organisasi.form', [
            'title' => 'Edit Struktur Organisasi',
            'action' => route($prefix.'.struktur-organisasi.update', $strukturOrganisasi),
            'strukturOrganisasi' => $strukturOrganisasi,
            'staffRoutes' => $staffRoutes,
        ]);
    }

    public function update(Request $request, StrukturOrganisasi $strukturOrganisasi)
    {
        $data = $request->validate([
            'jabatan' => ['required', 'string', 'max:255'],
            'nama' => ['required', 'string', 'max:255'],
            'urutan' => ['nullable', 'integer', 'min:1'],
            'tingkat' => ['required', 'integer', 'between:1,7'],
        ]);
        $data['urutan'] = $data['urutan'] ?? $strukturOrganisasi->urutan;

        $strukturOrganisasi->update($data);

        $indexRoute = auth()->user()->role === 'staff'
            ? 'staff.struktur-organisasi.index'
            : 'admin.struktur-organisasi.index';

        return redirect()->route($indexRoute)
            ->with('success', 'Data struktur organisasi berhasil diperbarui.');
    }

    public function destroy(StrukturOrganisasi $strukturOrganisasi)
    {
        $strukturOrganisasi->delete();

        return redirect()->route('admin.struktur-organisasi.index')
            ->with('success', 'Data struktur organisasi berhasil dihapus.');
    }
}
