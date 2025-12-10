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

class UserController extends Controller
{
    public function view(){

        $user = DB::table('tb_akun')
        ->get();

        return view('superadmin.user.view', compact('user'));
    }

    //Simpan Data
    public function store(Request $request)
    {

        $id_user=DB::table('tb_akun')
        ->latest('id_user', 'DESC')
        ->first();

        $kodeobjek ="450";

        if($id_user == null){
            $nomorurut = "01";
        }else{
            $nomorurut = substr($id_user->id_user, 3, 2) + 1;
            $nomorurut = str_pad($nomorurut, 2, "0", STR_PAD_LEFT);
        }
        $id=$kodeobjek.$nomorurut;

        $username = $request->username;
        $password = $request->password;
        $nama = $request->nama;
        $nip = $request->nip;
        $tgl_lahir = $request->tgl_lahir;
        $jabatan = $request->jabatan;
        $role = $request->role;


        $data = [
            'id_user'       => $id,
            'username'      => $username,
            'password'      => Hash::make('username'),
            'nama'          => $nama,
            'nip'           => $nip,
            'tgl_lahir'     => $tgl_lahir,
            'jabatan'       => $jabatan,
            'role'          => $role,
            'status'        => '1'
        ];
        $simpan = DB::table('tb_akun')->insert($data);
        if ($simpan) {
            return Redirect::back()->with(['success' => 'Data Berhasil Disimpan.']);
        } else {
            return Redirect::back()->with(['warning' => 'Data Gagal Disimpan.']);
        }
    }

    //Edit Data
    public function edit(Request $request)
    {
        $id_user = $request->id_user;
        $id = Crypt::decrypt($id_user);

        $user = DB::table('tb_akun')
        ->where('id_user', $id)
        ->first();

        return view('superadmin.user.edit', compact('id', 'user'));
    }

     public function update(Request $request)
    {
        $id = $request->id;
        $id_user = Crypt::decrypt($id);

        $username = $request->username;
        $nama = $request->nama;
        $nip = $request->nip;
        $tgl_lahir = $request->tgl_lahir;
        $jabatan = $request->jabatan;
        $role = $request->role;
        $status = $request->status;

         $data = [
            'username'      => $username,
            'nama'          => $nama,
            'nip'           => $nip,
            'tgl_lahir'     => $tgl_lahir,
            'jabatan'       => $jabatan,
            'role'          => $role,
            'status'        => $status
        ];

        $update = DB::table('tb_akun')->where('id_user', $id_user)->update($data);
          if ($update) {
            return Redirect::back()->with(['success' => 'Data Berhasil Diubah']);
        } else {
            return Redirect::back()->with(['warning' => 'Data Gagal Diubah']);
        }
    }


    public function hapus($id_user)
    {

        $id_user = Crypt::decrypt($id_user);
        $delete = DB::table('tb_akun')->where('id_user', $id_user)->delete();
          if ($delete) {
            return Redirect::back()->with(['success' => 'Data Berhasil Dihapus']);
        } else {
            return Redirect::back()->with(['warning' => 'Data Gagal Dihapus']);
        }
    }
}
