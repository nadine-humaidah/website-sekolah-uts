<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BeritaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = Berita::with('user')->latest();
        $role = auth()->user()->role ?? null;

        if (!in_array($role, ['admin', 'guru', 'staff'], true)) {
            $query->where('status', 'published');
            if (request('search')) {
                $query->where(function ($search) {
                    $search->where('judul', 'like', '%' . request('search') . '%')
                        ->orWhere('excerpt', 'like', '%' . request('search') . '%');
                });
            }
        } else {
            if (request('status')) {
                $query->where('status', request('status'));
            }
            if (request('search')) {
                $query->where('judul', 'like', '%' . request('search') . '%');
            }
        }

        $berita = $query->paginate(10)->withQueryString();
        return view('berita.index', compact('berita'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('berita.form', [
            'title' => 'Tambah Berita',
            'action' => route(auth()->user()->role === 'staff' ? 'staff.berita.store' : 'admin.berita.store'),
            'berita' => null,
            'indexRoute' => auth()->user()->role === 'staff' ? 'staff.berita.index' : 'admin.berita.index',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'tanggal' => 'nullable|date',
            'status' => 'required|in:draft,published',
            'excerpt' => 'nullable|string|max:500',
            'gambar' => 'nullable|image|max:2048',
        ]);
        $data['user_id'] = auth()->id();
        $data['tanggal'] = $data['tanggal'] ?? now()->toDateString();
        $data['slug'] = Str::slug($data['judul']);
        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('berita', 'public');
        }

        Berita::create($data);

        $indexRoute = auth()->user()->role === 'staff' ? 'staff.berita.index' : 'admin.berita.index';

        return redirect()->route($indexRoute)->with('success', 'Berita berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Berita $berita)
    {
        if ($berita->status !== 'published' && (!auth()->check() || !in_array(auth()->user()->role, ['admin', 'guru', 'staff'], true))) {
            abort(404);
        }

        $related = Berita::with('user')
            ->where('status', 'published')
            ->whereKeyNot($berita->id)
            ->latest()
            ->take(3)
            ->get();

        return view('berita.show', compact('berita', 'related'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Berita $berita)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        return view('berita.form', [
            'title' => 'Edit Berita',
            'action' => route('admin.berita.update', $berita),
            'berita' => $berita,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Berita $berita)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $data = $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'tanggal' => 'nullable|date',
            'status' => 'required|in:draft,published',
            'excerpt' => 'nullable|string|max:500',
            'gambar' => 'nullable|image|max:2048',
        ]);
        $data['tanggal'] = $data['tanggal'] ?? $berita->tanggal;
        $data['slug'] = Str::slug($data['judul']);
        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('berita', 'public');
        }

        $berita->update($data);

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Berita $berita)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $berita->delete();

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil dihapus.');
    }
}