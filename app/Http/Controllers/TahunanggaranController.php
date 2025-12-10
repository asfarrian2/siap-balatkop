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

class TahunanggaranController extends Controller
{
    public function view(){

        $tahun = DB::table('tb_tahun')
        ->get();

        return view('superadmin.tahun.view', compact('tahun'));
    }

    //Simpan Data
    public function store(Request $request)
    {

        $id_tahun=DB::table('tb_tahun')
        ->latest('id_tahun', 'DESC')
        ->first();

        $kodeobjek ="T-";

        if($id_tahun == null){
            $nomorurut = "01";
        }else{
            $nomorurut = substr($id_tahun->id_tahun, 2, 2) + 1;
            $nomorurut = str_pad($nomorurut, 2, "0", STR_PAD_LEFT);
        }
        $id=$kodeobjek.$nomorurut;

        $tahun = $request->nama;

        $data = [
            'id_tahun'  => $id,
            'tahun'     => $tahun,
            'status'    => '1'
        ];
        $simpan = DB::table('tb_tahun')->insert($data);
        if ($simpan) {
            return Redirect::back()->with(['success' => 'Data Berhasil Disimpan.']);
        } else {
            return Redirect::back()->with(['warning' => 'Data Gagal Disimpan.']);
        }
    }

        //Edit Data
    public function edit(Request $request)
    {
        $id_tahun = $request->id_tahun;
        $id = Crypt::decrypt($id_tahun);

        $tahun = DB::table('tb_tahun')
        ->where('id_tahun', $id)
        ->first();

        return view('superadmin.tahun.edit', compact('id', 'tahun'));
    }

     public function update(Request $request)
    {
        $id = $request->id;
        $id_tahun = Crypt::decrypt($id);

        $nama = $request->nama;
        $status = $request->status;

         $data = [
            'tahun'      => $nama,
            'status'     => $status
        ];

        $update = DB::table('tb_tahun')->where('id_tahun', $id_tahun)->update($data);
          if ($update) {
            return Redirect::back()->with(['success' => 'Data Berhasil Diubah']);
        } else {
            return Redirect::back()->with(['warning' => 'Data Gagal Diubah']);
        }
    }


    public function hapus($id_tahun)
    {

        $id_tahun = Crypt::decrypt($id_tahun);
        $delete = DB::table('tb_tahun')->where('id_tahun', $id_tahun)->delete();
          if ($delete) {
            return Redirect::back()->with(['success' => 'Data Berhasil Dihapus']);
        } else {
            return Redirect::back()->with(['warning' => 'Data Gagal Dihapus']);
        }
    }


}
