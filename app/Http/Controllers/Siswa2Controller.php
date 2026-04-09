<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Siswa2Controller extends Controller
{
    function index(){
        $nama = "Aidil";
        $jk = "laki-laki";
        return view('aidil',compact('nama','jk'));
    }
}
