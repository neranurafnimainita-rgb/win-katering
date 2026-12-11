<?php

namespace App\Controllers;

use App\Models\PenggunaModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('logged_in')) {
            return redirect()->to('/dashboard');
        }

        return view('auth/login');
    }

    public function attempt()
    {
        $aturan = [
            'username' => ['label' => 'Username', 'rules' => 'required|min_length[3]|max_length[30]'],
            'password' => ['label' => 'Password', 'rules' => 'required|min_length[3]'],
            'role'     => ['label' => 'Peran', 'rules' => 'required|in_list[karyawan,pemilik]'],
        ];
        if (! $this->validate($aturan)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $user = (new PenggunaModel())
            ->where('username', $this->request->getPost('username'))
            ->where('role', $this->request->getPost('role'))
            ->first();

        if (! $user || ! password_verify((string) $this->request->getPost('password'), $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Login gagal: username, password, atau peran tidak sesuai.');
        }

        session()->regenerate();
        session()->set([
            'logged_in'     => true,
            'id_pengguna'   => (int) $user['id_pengguna'],
            'nama_pengguna' => $user['nama_pengguna'],
            'role'          => $user['role'],
        ]);

        return redirect()->to('/dashboard')->with('success', 'Selamat datang, ' . $user['nama_pengguna'] . '.');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login')->with('success', 'Anda telah keluar.');
    }
}
