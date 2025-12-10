<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Akun;

class AuthController extends Controller
{
    public function view(){

        $tahun  = DB::table('tb_tahun')
        ->where('status', '1')
        ->get();

        return view('auth.login', compact('tahun'));
    }

    public function viewsp(){

        return view('auth.loginsp');
    }


    public function loginAdmin(Request $request)
    {
         if (Auth::guard('admin')->attempt(['email' => $request->username, 'password' => $request->password])) {
            return redirect('/superadmin/home');
        } else {
            return redirect('/spadmin')->with(['warning' => 'Email / Password Salah']);
        }

    }

    public function loginUser(Request $request)
    {
         if (Auth::guard('operator')->attempt(['username' => $request->username, 'password' => $request->password])) {

            return redirect('/home');
        } else {
            return redirect('/')->with(['warning' => 'Email / Password Salah']);
        }

    }

   public function logout(Request $request) {
    Auth::guard('admin')->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/spadmin');
}


}
