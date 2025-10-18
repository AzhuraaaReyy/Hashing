<?php

namespace App\Http\Controllers;

use App\Models\UserSecure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;

class LoginController extends Controller
{
    //
    public function login()
    {
        return view('Login');
    }

    public function Auth(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        $username = $request->username;
        $password = $request->password;

        $user = UserSecure::where('username', $username)->first();
        if (!$user) {
            return back()->withErrors(['username' => 'Username Tidak Ditemukan,Silahkan Mendaftar Terlebih Dahulu!'])->onlyInput('username');
        }

        $salt_value = $user->salt_value;
        $hash_value = hash('sha256', $password);
        $check_final_hash = hash('sha256', $hash_value . $salt_value);

        if ($check_final_hash === $user->final_hash) {
            Auth::login($user);
            $request->session()->regenerate();
            return redirect('/main')->with('success', 'Kamuu Berhasil Login');
        } else {
            return redirect('/')->withErrors(['password' => 'Password yang anda masukkan salah!'])->onlyInput('username');
        }
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
