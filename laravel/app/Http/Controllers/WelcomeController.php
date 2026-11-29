<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Support\Facades\Schema;

class WelcomeController extends Controller
{
    /**
     * Tampilkan halaman utama (Landing Page).
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $berita = Schema::hasTable('beritas')
            ? Berita::where('status', 'published')->latest()->take(3)->get()
            : collect();

        return view('welcome', compact('berita'));
    }
}