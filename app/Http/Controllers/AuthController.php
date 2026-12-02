<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    private function ensureDefaultUsers(): void
    {
        $defaults = [
            [
                'username' => 'admin',
                'name'     => 'Admin Kesiswaan DELASTA',
                'password' => 'admin123',
                'role'     => 'Admin',
                'ekskul'   => 'Semua Ekstrakurikuler',
            ],
            [
                'username' => 'futsal',
                'name'     => 'Coach Futsal Leopard',
                'password' => 'futsal18',
                'role'     => 'Pelatih',
                'ekskul'   => 'Futsal',
            ],
        ];

        foreach ($defaults as $data) {
            User::firstOrCreate(
                ['username' => $data['username']],
                [
                    'name'     => $data['name'],
                    'password' => Hash::make($data['password']),
                    'role'     => $data['role'],
                    'ekskul'   => $data['ekskul'],
                ]
            );
        }
    }

    public function showLogin()
    {
        if (session()->has('user_logged_in')) {
            return redirect('/');
        }
        return view('auth.login');
    }

    public function processLogin(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:50',
            'password' => 'required|string',
        ]);

        $this->ensureDefaultUsers();

        $username = strtolower(trim($request->username));
        $dbUser = User::where('username', $username)->first();

        if ($dbUser && Hash::check($request->password, $dbUser->password)) {
            session([
                'user_logged_in' => true,
                'user_id'        => $dbUser->id,
                'user_username'  => $dbUser->username,
                'user_nama'      => $dbUser->name,
                'user_role'      => $dbUser->role,
                'user_ekskul'    => $dbUser->ekskul,
            ]);

            return redirect('/')->with('success', 'Selamat datang kembali, ' . $dbUser->name . '!');
        }

        return redirect()->back()->with('error', 'Username atau Password salah! Silakan periksa kembali.');
    }

    public function showRegister()
    {
        if (session()->has('user_logged_in')) {
            return redirect('/');
        }
        return view('auth.register');
    }

    public function processRegister(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:50',
            'password' => 'required|string|min:6',
            'nama'     => 'required|string|max:255',
            'ekskul'   => 'required|string',
        ]);

        $this->ensureDefaultUsers();

        $username = strtolower(trim($request->username));

        if (User::where('username', $username)->exists()) {
            return redirect()->back()->with('error', 'Username tersebut sudah digunakan. Silakan pilih username lain.');
        }

        User::create([
            'username' => $username,
            'name'     => trim($request->nama),
            'password' => Hash::make($request->password),
            'role'     => 'Pembina/Pelatih',
            'ekskul'   => trim($request->ekskul),
        ]);

        return redirect()->route('login')->with('success', 'Pendaftaran akun berhasil! Silakan login dengan akun baru Anda.');
    }

    public function logout()
    {
        session()->forget(['user_logged_in', 'user_id', 'user_username', 'user_nama', 'user_role', 'user_ekskul']);
        return redirect()->route('login')->with('success', 'Anda telah berhasil keluar dari sistem.');
    }
}