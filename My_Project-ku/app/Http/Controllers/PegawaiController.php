<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pegawai;

class PegawaiController extends Controller
{
    // Menampilkan halaman utama dan semua data pegawai
    public function index()
    {
        $pegawai = Pegawai::all();

        return view('karyawan.index', compact('pegawai'));
    }

    // Menyimpan data pegawai baru ke database
    public function create(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'posisi' => 'required',
            'gaji' => 'required|numeric',
        ]);

        Pegawai::create([
            'nama' => $request->nama,
            'posisi' => $request->posisi,
            'gaji' => $request->gaji,
        ]);

        return redirect('/pegawai')->with('success', 'Data pegawai berhasil ditambahkan!');
    }

    // Menampilkan halaman tambah pegawai
    public function createView()
    {
        return view('karyawan.create');
    }
}
