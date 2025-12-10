<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class LaporanController extends Controller
{
    public function admin(){

        $diklat = DB::table('tb_diklat')
        ->leftJoin('tb_seksi', 'tb_diklat.id_seksi', '=', 'tb_seksi.id_seksi')
        ->select('tb_diklat.*', 'tb_seksi.seksi')
        ->get();

        $seksi = DB::table('tb_seksi')
        ->get();

        $tahun = DB::table('tb_tahun')
        ->get();

        return view('superadmin.diklat.view', compact('diklat','seksi', 'tahun'));
    }

    public function operator(){

        $diklat = DB::table('tb_diklat')
        ->leftJoin('tb_seksi', 'tb_diklat.id_seksi', '=', 'tb_seksi.id_seksi')
        ->select('tb_diklat.*', 'tb_seksi.seksi')
        ->get();

        $seksi = DB::table('tb_seksi')
        ->get();

        $tahun = DB::table('tb_tahun')
        ->get();

        return view('user.laporan.view', compact('diklat','seksi', 'tahun'));
    }

    public function cetak(){



        $diklat = DB::table('tb_diklat')
        ->leftJoin('tb_seksi', 'tb_diklat.id_seksi', '=', 'tb_seksi.id_seksi')
        ->select('tb_diklat.*', 'tb_seksi.seksi')
        ->where('id_tahun', $id_tahun)
        ->get();

        $seksi = DB::table('tb_seksi')
        ->get();

        $tahun = DB::table('tb_tahun')
        ->get();

        return view('user.laporan.view', compact('diklat','seksi', 'tahun'));
    }


}
