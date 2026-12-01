<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    private string $usersStorageFile = 'registered_users.json';

    private function loadPersistedUsers(): ?array
    {
        if (!Storage::disk('local')->exists($this->usersStorageFile)) {
            return null;
        }

        $decoded = json_decode(Storage::disk('local')->get($this->usersStorageFile), true);

        return is_array($decoded) ? $decoded : null;
    }

    private function savePersistedUsers(array $users): void
    {
        Storage::disk('local')->put(
            $this->usersStorageFile,
            json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );
    }

    private function getUsers()
    {
        if (!session()->has('registered_users')) {
            $persistedUsers = $this->loadPersistedUsers();

            if ($persistedUsers !== null) {
                session(['registered_users' => $persistedUsers]);
            } else {
                $defaultUsers = [
                    'admin' => [
                        'password' => 'admin123',
                        'nama'     => 'Admin Kesiswaan DELASTA',
                        'role'     => 'Admin',
                        'ekskul'   => 'Semua Ekstrakurikuler'
                    ],
                    'futsal' => [
                        'password' => 'futsal18',
                        'nama'     => 'Coach Futsal Leopard',
                        'role'     => 'Pelatih',
                        'ekskul'   => 'Futsal'
                    ],
                ];
                session(['registered_users' => $defaultUsers]);
                $this->savePersistedUsers($defaultUsers);
            }
        }

        // Tambahan sinkronisasi ke Database MySQL agar permanen saat di-hosting
        $users = session('registered_users');
        if (is_array($users)) {
            foreach ($users as $uname => $data) {
                User::firstOrCreate(
                    ['username' => strtolower(trim((string) $uname))],
                    [
                        'name'     => $data['nama'] ?? $uname,
                        'password' => Hash::make($data['password'] ?? '123456'),
                        'role'     => $data['role'] ?? 'Pembina/Pelatih',
                        'ekskul'   => $data['ekskul'] ?? 'Semua Ekstrakurikuler',
                    ]
                );
            }
        }

        return $users;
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
        $username = strtolower(trim($request->username));
        $password = $request->password;
        $users = $this->getUsers();

        // 1. Cek lewat Database MySQL terlebih dahulu (Permanen di Hosting)
        $dbUser = User::where('username', $username)->first();
        if ($dbUser && Hash::check($password, $dbUser->password)) {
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

        // 2. Fallback cek ke array session / file JSON lama
        if (isset($users[$username]) && $users[$username]['password'] === $password) {
            session([
                'user_logged_in' => true,
                'user_username'  => $username,
                'user_nama'      => $users[$username]['nama'],
                'user_role'      => $users[$username]['role'],
                'user_ekskul'    => $users[$username]['ekskul'],
            ]);

            return redirect('/')->with('success', 'Selamat datang kembali, ' . $users[$username]['nama'] . '!');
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

        $username = strtolower(trim($request->username));
        $users = $this->getUsers();

        if (isset($users[$username]) || User::where('username', $username)->exists()) {
            return redirect()->back()->with('error', 'Username tersebut sudah digunakan. Silakan pilih username lain.');
        }

        $users[$username] = [
            'password' => $request->password,
            'nama'     => $request->nama,
            'role'     => 'Pembina/Pelatih',
            'ekskul'   => $request->ekskul
        ];

        session(['registered_users' => $users]);
        $this->savePersistedUsers($users);

        // Tambahan simpan permanen ke Database MySQL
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