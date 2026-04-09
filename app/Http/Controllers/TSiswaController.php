<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TSiswaController extends Controller
{
    // Tampilkan semua data siswa
    public function index()
    {
        $data = DB::table('t_siswa')->get();
        return view('siswa.index', compact('data'));
    }

    // Tampilkan form tambah
    public function create()
    {
        return view('siswa.create');
    }

    // Simpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required|unique:t_siswa,nis',
            'nama_lengkap' => 'required',
            'jenis_kelamin' => 'required|in:L,P',
            'golongan_darah' => 'required'
        ]);

        DB::table('t_siswa')->insert([
            'nis' => $request->nis,
            'nama_lengkap' => $request->nama_lengkap,
            'jenis_kelamin' => $request->jenis_kelamin,
            'golongan_darah' => $request->golongan_darah,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil ditambahkan!');
    }
}
