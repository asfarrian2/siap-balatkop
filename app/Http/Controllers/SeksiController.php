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

class SeksiController extends Controller
{
    public function view(){

        $seksi = DB::table('tb_seksi')
        ->get();

        return view('superadmin.seksi.view', compact('seksi'));
    }

    //Simpan Data
    public function store(Request $request)
    {

        $id_seksi=DB::table('tb_seksi')
        ->latest('id_seksi', 'DESC')
        ->first();

        $kodeobjek ="S-";

        if($id_seksi == null){
            $nomorurut = "01";
        }else{
            $nomorurut = substr($id_seksi->id_seksi, 2, 2) + 1;
            $nomorurut = str_pad($nomorurut, 2, "0", STR_PAD_LEFT);
        }
        $id=$kodeobjek.$nomorurut;

        $seksi = $request->nama;

        $data = [
            'id_seksi'  => $id,
            'seksi'     => $seksi,
            'status'    => '1'
        ];
        $simpan = DB::table('tb_seksi')->insert($data);
        if ($simpan) {
            return Redirect::back()->with(['success' => 'Data Berhasil Disimpan.']);
        } else {
            return Redirect::back()->with(['warning' => 'Data Gagal Disimpan.']);
        }
    }

    //Edit Data
    public function edit(Request $request)
    {
        $id_seksi = $request->id_seksi;
        $id = Crypt::decrypt($id_seksi);

        $seksi = DB::table('tb_seksi')
        ->where('id_seksi', $id)
        ->first();

        return view('superadmin.seksi.edit', compact('id', 'seksi'));
    }

     public function update(Request $request)
    {
        $id = $request->id;
        $id_seksi = Crypt::decrypt($id);

        $nama = $request->nama;
        $status = $request->status;

         $data = [
            'seksi'      => $nama,
            'status'     => $status
        ];

        $update = DB::table('tb_seksi')->where('id_seksi', $id_seksi)->update($data);
          if ($update) {
            return Redirect::back()->with(['success' => 'Data Berhasil Diubah']);
        } else {
            return Redirect::back()->with(['warning' => 'Data Gagal Diubah']);
        }
    }


    public function hapus($id_seksi)
    {

        $id_seksi = Crypt::decrypt($id_seksi);
        $delete = DB::table('tb_seksi')->where('id_seksi', $id_seksi)->delete();
          if ($delete) {
            return Redirect::back()->with(['success' => 'Data Berhasil Dihapus']);
        } else {
            return Redirect::back()->with(['warning' => 'Data Gagal Dihapus']);
        }
    }


}
