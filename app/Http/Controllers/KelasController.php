<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KelasController extends Controller
{
    public function index()
    {
        $dataKelas = DB::table('t_kelas')->get();
        return view('kelas.index', compact('dataKelas'));
    }

    public function create()
    {
        return view('kelas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kelas' => 'required',
            'jurusan' => 'required',
            'lokasi_ruangan' => 'required',
            'nama_wali_kelas' => 'required',
        ]);

        try {
            DB::table('t_kelas')->insert([
                'nama_kelas' => $request->nama_kelas,
                'jurusan' => $request->jurusan,
                'lokasi_ruangan' => $request->lokasi_ruangan,
                'nama_wali_kelas' => $request->nama_wali_kelas,
            ]);

            return redirect('/kelas')->with('success', 'Data kelas berhasil disimpan!');
        } catch (\Exception $e) {
            return redirect('/kelas')->with('error', 'Terjadi kesalahan saat menyimpan data.');
        }
    }

public function edit($id)
{
    $kelas = DB::table('t_kelas')->where('id', $id)->first();
    return view('kelas.edit', compact('kelas'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'nama_kelas' => 'required',
        'jurusan' => 'required',
        'lokasi_ruangan' => 'required',
        'nama_wali_kelas' => 'required',
    ]);

    DB::table('t_kelas')->where('id', $id)->update([
        'nama_kelas' => $request->nama_kelas,
        'jurusan' => $request->jurusan,
        'lokasi_ruangan' => $request->lokasi_ruangan,
        'nama_wali_kelas' => $request->nama_wali_kelas,
    ]);

    return redirect('/kelas')->with('success', 'Data berhasil diperbarui!');
}



public function destroy($id)
{
    DB::table('t_kelas')->where('id', $id)->delete();

    return redirect('/kelas')->with('success', 'Data berhasil dihapus!');
}




}
