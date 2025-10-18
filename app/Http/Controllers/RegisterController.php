<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Illuminate\Support\Facades\Crypt;
use App\Models\UserSecure;

class RegisterController extends Controller
{
    //
    public function register()
    {
        return view('Register');
    }

    public function store(Request $request)
    {
        $request->validate(
            [
                'username' => 'required|string|unique:usersecure',
                'password' => 'required|string|min:8'
            ],
            [
                'username.unique' => 'Username sudah digunakan,silahkan gunakan username yang lain!',
                'password.min' => 'password minimal harus 8 karakter!'
            ]
        );

        $username = $request->username;
        $password = $request->password;


        $pwd_enkrip = Crypt::encryptString($password);

        $hash_value = hash('sha256', $password);

        $salt_value = bin2hex(random_bytes(16));

        $final_hash = hash('sha256', $hash_value . $salt_value);

        UserSecure::Create([
            'username' => $username,
            'password' => $password,
            'pwd_enkrip' => $pwd_enkrip,
            'hash_value' => $hash_value,
            'salt_value' => $salt_value,
            'final_hash' => $final_hash,

        ]);
        return redirect('/')->with('success', 'Berhasil Regristasi');
    }
}
