<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Siswa1Controller extends Controller
{
    function index(){
        $nama = "Moses";
        $jk = "laki-laki";
        return view('moses',compact('nama','jk'));
    }
}
