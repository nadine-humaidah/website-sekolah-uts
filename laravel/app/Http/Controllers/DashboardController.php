<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\PpdbPendaftaran;
use App\Models\User;

class DashboardController extends Controller
{
    private const WEEKDAYS = [
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
        7 => 'Minggu',
    ];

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
        if (auth()->user()->role === 'siswa') {
            return $this->siswaDashboard();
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
        $classroom = auth()->user()->classroom;
        $studentSchedules = $classroom
            ? $classroom->schedules()->with('teacher')->orderBy('weekday')->orderBy('starts_at')->get()
            : collect();
        $weekdays = self::WEEKDAYS;

        return view('dashboard', compact('stats', 'recentBerita', 'classroom', 'studentSchedules', 'weekdays'));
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