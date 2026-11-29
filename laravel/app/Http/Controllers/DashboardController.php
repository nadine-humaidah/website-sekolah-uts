<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\PpdbPendaftaran;
use App\Models\User;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman dashboard.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        if (auth()->user()->role === 'staff') {
            return redirect()->route('staff.dashboard');
        }

        $stats = [
            'total_user'   => User::count(),
            'total_guru'   => User::where('role', 'guru')->count(),
            'total_siswa'  => User::where('role', 'siswa')->count(),
            'total_berita' => Berita::count(),
        ];
        $recentBerita = Berita::with('user')->latest()->take(5)->get();

        return view('dashboard', compact('stats', 'recentBerita'));
    }

    public function guruDashboard()
    {
        $stats = [
            'total_user'   => User::count(),
            'total_guru'   => User::where('role', 'guru')->count(),
            'total_siswa'  => User::where('role', 'siswa')->count(),
            'total_berita' => Berita::count(),
        ];
        $recentBerita = Berita::with('user')->latest()->take(5)->get();

        return view('dashboard', compact('stats', 'recentBerita'));
    }

    public function siswaDashboard()
    {
        $stats = [
            'total_user'   => User::count(),
            'total_guru'   => User::where('role', 'guru')->count(),
            'total_siswa'  => User::where('role', 'siswa')->count(),
            'total_berita' => Berita::where('status', 'published')->count(),
        ];
        $recentBerita = Berita::with('user')->where('status', 'published')->latest()->take(5)->get();

        return view('dashboard', compact('stats', 'recentBerita'));
    }

    public function staffDashboard()
    {
        $stats = [
            'pending_ppdb' => PpdbPendaftaran::where('status', 'menunggu')->count(),
            'total_siswa' => User::where('role', 'siswa')->count(),
            'total_guru' => User::where('role', 'guru')->count(),
            'published_announcements' => Berita::where('status', 'published')->count(),
        ];
        $recentBerita = Berita::with('user')->latest()->take(5)->get();

        return view('dashboard', compact('stats', 'recentBerita'));
    }
}