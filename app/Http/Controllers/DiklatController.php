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

class DiklatController extends Controller
{
    public function view(){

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

    //Simpan Data
    public function store(Request $request)
    {

        $id_diklat=DB::table('tb_diklat')
        ->latest('id_diklat', 'DESC')
        ->first();

        $kodeobjek ="DK-";

        if($id_diklat == null){
            $nomorurut = "00000001";
        }else{
            $nomorurut = substr($id_diklat->id_diklat, 3, 8) + 1;
            $nomorurut = str_pad($nomorurut, 8, "0", STR_PAD_LEFT);
        }
        $id=$kodeobjek.$nomorurut;

        $nama      = $request->nama;
        $tgl_mulai = $request->tgl_mulai;
        $tgl_akhir = $request->tgl_akhir;
        $id_seksi  = $request->id_seksi;
        $id_tahun  = $request->id_tahun;


        $data = [
            'id_diklat'     => $id,
            'nama'          => $nama,
            'tgl_mulai'     => $tgl_mulai,
            'tgl_akhir'     => $tgl_akhir,
            'status'        => '0',
            'id_seksi'      => $id_seksi,
            'id_tahun'      => $id_tahun
        ];
        $simpan = DB::table('tb_diklat')->insert($data);
        if ($simpan) {
            return Redirect::back()->with(['success' => 'Data Berhasil Disimpan.']);
        } else {
            return Redirect::back()->with(['warning' => 'Data Gagal Disimpan.']);
        }
    }

    //Edit Data
    public function edit(Request $request)
    {
        $id_diklat = $request->id_diklat;
        $id = Crypt::decrypt($id_diklat);

        $diklat = DB::table('tb_diklat')
        ->leftJoin('tb_seksi', 'tb_diklat.id_seksi', '=', 'tb_seksi.id_seksi')
        ->leftJoin('tb_tahun', 'tb_diklat.id_tahun', '=', 'tb_tahun.id_tahun')
        ->select('tb_diklat.*', 'tb_seksi.seksi', 'tb_tahun.tahun')
        ->where('id_diklat', $id)
        ->first();

        $seksi = DB::table('tb_seksi')
        ->get();

        $tahun = DB::table('tb_tahun')
        ->get();

        return view('superadmin.diklat.edit', compact('id', 'diklat','seksi', 'tahun'));
    }

     public function update(Request $request)
    {
        $id = $request->id;
        $id_diklat = Crypt::decrypt($id);

        $nama      = $request->nama;
        $tgl_mulai = $request->tgl_mulai;
        $tgl_akhir = $request->tgl_akhir;
        $status    = $request->status;
        $id_seksi  = $request->id_seksi;
        $id_tahun  = $request->id_tahun;

         $data = [
            'nama'          => $nama,
            'tgl_mulai'     => $tgl_mulai,
            'tgl_akhir'     => $tgl_akhir,
            'status'        => $status,
            'id_seksi'      => $id_seksi,
            'id_tahun'      => $id_tahun
        ];

        $update = DB::table('tb_diklat')->where('id_diklat', $id_diklat)->update($data);
          if ($update) {
            return Redirect::back()->with(['success' => 'Data Berhasil Diubah']);
        } else {
            return Redirect::back()->with(['warning' => 'Data Gagal Diubah']);
        }
    }


    public function hapus($id_diklat)
    {
        $id_diklat = Crypt::decrypt($id_diklat);
        $delete = DB::table('tb_diklat')->where('id_diklat', $id_diklat)->delete();
          if ($delete) {
            return Redirect::back()->with(['success' => 'Data Berhasil Dihapus']);
        } else {
            return Redirect::back()->with(['warning' => 'Data Gagal Dihapus']);
        }
    }

        public function Uview(){

        $id_tahun   = Auth::guard('operator')->user()->id_tahun;

        $diklat = DB::table('tb_diklat')
        ->leftJoin('tb_seksi', 'tb_diklat.id_seksi', '=', 'tb_seksi.id_seksi')
        ->select('tb_diklat.*', 'tb_seksi.seksi')
        ->where('id_tahun', $id_tahun)
        ->get();

        $seksi = DB::table('tb_seksi')
        ->get();

        $tahun = DB::table('tb_tahun')
        ->get();

        return view('user.diklat.view', compact('diklat', 'seksi', 'tahun'));
    }

    //Simpan Data
    public function Ustore(Request $request)
    {

        $id_tahun   = Auth::guard('operator')->user()->id_tahun;

        $id_diklat=DB::table('tb_diklat')
        ->latest('id_diklat', 'DESC')
        ->first();

        $kodeobjek ="DK-";

        if($id_diklat == null){
            $nomorurut = "00000001";
        }else{
            $nomorurut = substr($id_diklat->id_diklat, 3, 8) + 1;
            $nomorurut = str_pad($nomorurut, 8, "0", STR_PAD_LEFT);
        }
        $id=$kodeobjek.$nomorurut;

        $nama      = $request->nama;
        $tgl_mulai = $request->tgl_mulai;
        $tgl_akhir = $request->tgl_akhir;
        $id_seksi  = $request->id_seksi;

        $data = [
            'id_diklat'     => $id,
            'nama'          => $nama,
            'tgl_mulai'     => $tgl_mulai,
            'tgl_akhir'     => $tgl_akhir,
            'status'        => '0',
            'id_seksi'      => $id_seksi,
            'id_tahun'      => $id_tahun
        ];
        $simpan = DB::table('tb_diklat')->insert($data);
        if ($simpan) {
            return Redirect::back()->with(['success' => 'Data Berhasil Disimpan.']);
        } else {
            return Redirect::back()->with(['warning' => 'Data Gagal Disimpan.']);
        }
    }

    //Edit Data
    public function Uedit(Request $request)
    {
        $id_diklat = $request->id_diklat;
        $id = Crypt::decrypt($id_diklat);

        $diklat = DB::table('tb_diklat')
        ->leftJoin('tb_seksi', 'tb_diklat.id_seksi', '=', 'tb_seksi.id_seksi')
        ->leftJoin('tb_tahun', 'tb_diklat.id_tahun', '=', 'tb_tahun.id_tahun')
        ->select('tb_diklat.*', 'tb_seksi.seksi', 'tb_tahun.tahun')
        ->where('id_diklat', $id)
        ->first();

        $seksi = DB::table('tb_seksi')
        ->get();

        $tahun = DB::table('tb_tahun')
        ->get();

        return view('user.diklat.edit', compact('id', 'diklat','seksi', 'tahun'));
    }

    public function Uupdate(Request $request)
    {
        $id = $request->id;
        $id_diklat = Crypt::decrypt($id);

        $nama      = $request->nama;
        $tgl_mulai = $request->tgl_mulai;
        $tgl_akhir = $request->tgl_akhir;
        $status    = $request->status;
        $id_seksi  = $request->id_seksi;

         $data = [
            'nama'          => $nama,
            'tgl_mulai'     => $tgl_mulai,
            'tgl_akhir'     => $tgl_akhir,
            'status'        => $status,
            'id_seksi'      => $id_seksi
        ];

        $update = DB::table('tb_diklat')->where('id_diklat', $id_diklat)->update($data);
          if ($update) {
            return Redirect::back()->with(['success' => 'Data Berhasil Diubah']);
        } else {
            return Redirect::back()->with(['warning' => 'Data Gagal Diubah']);
        }
    }

    public function Uhapus($id_diklat)
    {
        $id_diklat = Crypt::decrypt($id_diklat);
        $delete = DB::table('tb_diklat')->where('id_diklat', $id_diklat)->delete();
          if ($delete) {
            return Redirect::back()->with(['success' => 'Data Berhasil Dihapus']);
        } else {
            return Redirect::back()->with(['warning' => 'Data Gagal Dihapus']);
        }
    }

}
