<?php

namespace App\Http\Controllers;

use App\Models\PpdbPendaftaran;
use Illuminate\Http\Request;

class AdminPpdbController extends Controller
{
    public function index()
    {
        $query = PpdbPendaftaran::latest();
        $status = request('status');

        if (in_array($status, ['menunggu', 'diproses', 'diterima', 'ditolak'], true)) {
            $query->where('status', $status);
        }

        if (request('search')) {
            $search = request('search');
            $query->where(function ($builder) use ($search) {
                $builder->where('nomor_pendaftaran', 'like', '%' . $search . '%')
                    ->orWhere('nama_lengkap', 'like', '%' . $search . '%')
                    ->orWhere('nisn', 'like', '%' . $search . '%');
            });
        }

        $pendaftar = $query->paginate(12)->withQueryString();

        $staffRoutes = auth()->user()->role === 'staff';

        return view('ppdb.admin-index', compact('pendaftar', 'staffRoutes'));
    }

    public function updateStatus(Request $request, PpdbPendaftaran $pendaftaran)
    {
        $data = $request->validate([
            'status' => ['required', 'in:menunggu,diproses,diterima,ditolak'],
        ]);

        $pendaftaran->update($data);

        $indexRoute = auth()->user()->role === 'staff' ? 'staff.ppdb.index' : 'admin.ppdb.index';

        return redirect()->route($indexRoute)
            ->with('success', 'Status pendaftaran berhasil diperbarui.');
    }
}
