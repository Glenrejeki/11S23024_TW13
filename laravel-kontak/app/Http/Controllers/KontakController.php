<?php

namespace App\Http\Controllers;

use App\Models\Kontak;
use Illuminate\Http\Request;

class KontakController extends Controller
{
    public function index()
    {
        $kontaks = Kontak::latest()->get();

        return view('kontak.index', compact('kontaks'));
    }

    public function create()
    {
        return view('kontak.create');
    }

    public function store(Request $request)
    {
        // Validasi sisi server
        $validated = $request->validate([
            'nama'    => 'required|max:100',
            'email'   => 'required|email|max:100',
            'telepon' => 'nullable|max:20',
            'pesan'   => 'required',
        ]);

        // Simpan data (aman, pakai Eloquent)
        Kontak::create($validated);

        return redirect()->route('kontak.index')
                         ->with('success', 'Data kontak berhasil disimpan.');
    }

    // method lain (show, edit, update, destroy) boleh dikosongkan dulu
}
