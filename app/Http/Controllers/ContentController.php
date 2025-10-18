<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserSecure;
use Illuminate\Support\Facades\Crypt;
use PhpParser\Node\Expr\FuncCall;
use Illuminate\Support\Facades\Auth;

class ContentController extends Controller
{
    //
    public function index()
    {
        $content = UserSecure::all();
        return view('content', compact('content'));
    }

    public function dekripsi()
    {
        return view('decrypt');
    }
    public function decrypt(Request $request, $id)
    {
        $request->validate(
            [
                'password' => 'required|string',
                'aksi' => 'required|string|in:encrypt,decrypt',
            ]
        );
        $id =  Auth::id();
        $de = UserSecure::findOrFail($id);

        try {
            if ($request->aksi === 'decrypt') {
                $decryptpassword = Crypt::decryptString($de->pwd_enkrip);
                if ($request->password === $decryptpassword) {
                    $de->decrypt = $decryptpassword;
                    $de->save();
                    return redirect('/decrypt')->with('success', 'Berhasil di Dekripsi');
                } else {
                    return redirect('/decrypt')->with('error', 'Password tidak cocok!');
                }
            } elseif ($request->aksi === 'encrypt') {
                $encryptpassword = Crypt::encryptString($de->decrypt);

                $de->pwd_enkrip = $encryptpassword;
                $de->save();
                return redirect('/decrypt')->with('success', 'Berhasil di Enkripsi');
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mendeskripsi : ' . $e->getMessage()
            ], 500);
        }
    }
    public function tabel()
    {
        $content = UserSecure::all();
        return view('tabel', compact('content'));
    }
}
