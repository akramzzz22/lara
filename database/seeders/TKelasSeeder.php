<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TKelasSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('t_kelas')->insert([
            ['nama_kelas' => 'XI RPL 1', 'jurusan' => 'Rekayasa Perangkat Lunak', 'lokasi_ruangan' => 'Gedung A - 101', 'nama_wali_kelas' => 'Bapak Andi Setiawan, S.Kom'],
            ['nama_kelas' => 'XI RPL 2', 'jurusan' => 'Rekayasa Perangkat Lunak', 'lokasi_ruangan' => 'Gedung A - 102', 'nama_wali_kelas' => 'Ibu Rina Kartika, S.Kom'],
            ['nama_kelas' => 'XI RPL 3', 'jurusan' => 'Rekayasa Perangkat Lunak', 'lokasi_ruangan' => 'Gedung A - 103', 'nama_wali_kelas' => 'Bapak Ardiansyah, S.Kom'],

            ['nama_kelas' => 'XI TAV 1', 'jurusan' => 'Teknik Audio Video', 'lokasi_ruangan' => 'Gedung B - 201', 'nama_wali_kelas' => 'Bapak Dedi Firmansyah, S.T'],
            ['nama_kelas' => 'XI TAV 2', 'jurusan' => 'Teknik Audio Video', 'lokasi_ruangan' => 'Gedung B - 202', 'nama_wali_kelas' => 'Ibu Nia Lestari, S.T'],
            ['nama_kelas' => 'XI TAV 3', 'jurusan' => 'Teknik Audio Video', 'lokasi_ruangan' => 'Gedung B - 203', 'nama_wali_kelas' => 'Bapak Asep Rahmat, S.T'],

            ['nama_kelas' => 'XI DKV 1', 'jurusan' => 'Desain Komunikasi Visual', 'lokasi_ruangan' => 'Gedung C - 301', 'nama_wali_kelas' => 'Bapak Rudi Hartono, S.Sn'],
            ['nama_kelas' => 'XI DKV 2', 'jurusan' => 'Desain Komunikasi Visual', 'lokasi_ruangan' => 'Gedung C - 302', 'nama_wali_kelas' => 'Ibu Sinta Dewi, S.Sn'],

            ['nama_kelas' => 'XI TKJ 1', 'jurusan' => 'Teknik Komputer dan Jaringan', 'lokasi_ruangan' => 'Gedung D - 401', 'nama_wali_kelas' => 'Bapak Fajar Hidayat, S.T'],
            ['nama_kelas' => 'XI TKJ 2', 'jurusan' => 'Teknik Komputer dan Jaringan', 'lokasi_ruangan' => 'Gedung D - 402', 'nama_wali_kelas' => 'Ibu Dwi Lestari, S.T'],

            ['nama_kelas' => 'XI TITL 1', 'jurusan' => 'Teknik Instalasi Tenaga Listrik', 'lokasi_ruangan' => 'Gedung E - 501', 'nama_wali_kelas' => 'Bapak Bambang Prasetyo, S.T'],
            ['nama_kelas' => 'XI TITL 2', 'jurusan' => 'Teknik Instalasi Tenaga Listrik', 'lokasi_ruangan' => 'Gedung E - 502', 'nama_wali_kelas' => 'Ibu Indah Puspita, S.T'],
            ['nama_kelas' => 'XI TITL 3', 'jurusan' => 'Teknik Instalasi Tenaga Listrik', 'lokasi_ruangan' => 'Gedung E - 503', 'nama_wali_kelas' => 'Bapak Doni Setiadi, S.T'],

            ['nama_kelas' => 'XI TOI 1', 'jurusan' => 'Teknik Otomotif Industri', 'lokasi_ruangan' => 'Gedung F - 601', 'nama_wali_kelas' => 'Bapak Ahmad Faisal, S.T'],
            ['nama_kelas' => 'XI TOI 2', 'jurusan' => 'Teknik Otomotif Industri', 'lokasi_ruangan' => 'Gedung F - 602', 'nama_wali_kelas' => 'Ibu Nur Aini, S.T'],
            ['nama_kelas' => 'XI TOI 3', 'jurusan' => 'Teknik Otomotif Industri', 'lokasi_ruangan' => 'Gedung F - 603', 'nama_wali_kelas' => 'Bapak Wahyu Setiawan, S.T'],
        ]);
    }
}
