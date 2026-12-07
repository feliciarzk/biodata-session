<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BiodataController extends Controller
{
    // Menampilkan form
    public function index()
    {
        return view('biodata.form');
    }

    // Menyimpan data ke session
    public function simpan(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'nim' => 'required|string|max:30',
        ]);

        session()->put('nama', $request->nama);
        session()->put('nim', $request->nim);

        return redirect()->route('biodata.hasil');
    }

    // Menampilkan hasil biodata
    public function hasil()
    {
        return view('biodata.hasil');
    }
}