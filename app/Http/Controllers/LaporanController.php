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
use Illuminate\Support\Facades\App;
use Barryvdh\DomPDF\Facade\Pdf;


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

    public function Ucetak(Request $request){

        $id_tahun = Auth::guard('operator')->user()->id_tahun;
        $id_seksi = $request->seksi;

        $tahun  = DB::table('tb_tahun')
                ->where('id_tahun', $id_tahun)
                ->first();

        if($id_seksi == 0 ){

        $diklat = DB::table('tb_diklat')
        ->leftJoin('tb_seksi', 'tb_diklat.id_seksi', '=', 'tb_seksi.id_seksi')
        ->leftJoin('tb_tahun', 'tb_diklat.id_tahun', '=', 'tb_tahun.id_tahun')
        ->select('tb_diklat.*', 'tb_seksi.seksi', 'tb_tahun.tahun')
        ->where('tb_diklat.id_tahun', $id_tahun)
        ->get();

        $pdf = App::make('dompdf.wrapper');
        $pdf->setPaper('A4', 'potrait', 'auto');
        $pdf->loadView('user.laporan.cetak', compact('diklat', 'tahun'));

        return $pdf->download('Laporan_Diklat_BalatkopUK.pdf');

        }else{
        $id_seksi = Crypt::decrypt($id_seksi);
        $diklat = DB::table('tb_diklat')
        ->leftJoin('tb_seksi', 'tb_diklat.id_seksi', '=', 'tb_seksi.id_seksi')
        ->leftJoin('tb_tahun', 'tb_diklat.id_tahun', '=', 'tb_tahun.id_tahun')
        ->select('tb_diklat.*', 'tb_seksi.seksi', 'tb_tahun.tahun')
        ->where('tb_diklat.id_tahun', $id_tahun)
        ->where('tb_diklat.id_seksi', $id_seksi)
        ->get();

        $seksi  = DB::table('tb_seksi')
        ->where('id_seksi', $id_seksi)
        ->first();

        $pdf = App::make('dompdf.wrapper');
        $pdf->setPaper('A4', 'potrait', 'auto');
        $pdf->loadView('user.laporan.cetaks', compact('diklat', 'tahun', 'seksi'));

        return $pdf->download('Laporan_Diklat_BalatkopUK.pdf');
        }
    }


}
