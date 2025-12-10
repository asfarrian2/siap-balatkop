<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class HomeController extends Controller
{
        public function view(){

        return view('superadmin.home.view');
    }

    public function Uview(){

        $id_tahun   = Auth::guard('operator')->user()->id_tahun;

        $bulanini = DB::table('tb_diklat')
        ->leftJoin('tb_seksi', 'tb_diklat.id_seksi', '=', 'tb_seksi.id_seksi')
        ->select('tb_diklat.*', 'tb_seksi.seksi')
        ->where('id_tahun', $id_tahun)
        ->get();

    $bulan_depan = date('m', strtotime('+1 month'));
    $bulan2 = DB::table('tb_diklat')
    ->leftJoin('tb_seksi', 'tb_diklat.id_seksi', '=', 'tb_seksi.id_seksi')
    ->select('tb_diklat.*', 'tb_seksi.seksi')
    ->whereRaw('MONTH(tgl_mulai) = ?', [$bulan_depan])
    ->where('id_tahun', $id_tahun)
    ->limit(7)
    ->get();

        return view('user.home.view', compact('bulanini', 'bulan2'));
    }

    public function error(){
        return view('errors.404');
    }
}
