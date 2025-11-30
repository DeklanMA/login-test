<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function showRegister()
    {
        return view('register');
    }

    public function register(RegisterRequest $request)
    {

        $user = User::create([
            'name'     => $request->name,
            'username' => $request->username,
            'password' => Hash::make($request->password),
        ]);

        return redirect('/')->with('success', 'Registrasi berhasil! Silakan login.');
    }


    public function login(LoginRequest $request)
    {

        $user = User::where('username', $request->username)->first();

        if (!$user) {
            return back()->with('error', 'Login gagal! ID atau Password salah.');
        }

        if (!Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Login gagal! ID atau Password salah.');
        }

        session([
            'user_id' => $user->id,
            'name'    => $user->name,
            'username' => $user->username,
        ]);

        return redirect('/home')->with('success', 'Selamat datang, ' . $user->name . '!');
    }

    public function home()
    {
        return view('home');
    }

    public function logout()
    {
        session()->flush();
        return redirect('/')->with('success', 'Anda telah logout.');
    }
}
