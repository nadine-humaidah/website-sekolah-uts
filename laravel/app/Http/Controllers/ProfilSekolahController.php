<?php

namespace App\Http\Controllers;

use App\Models\StrukturOrganisasi;

class ProfilSekolahController extends Controller
{
    public function index()
    {
        $strukturOrganisasi = StrukturOrganisasi::orderBy('tingkat')
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        return view('profile.index', compact('strukturOrganisasi'));
    }
}
