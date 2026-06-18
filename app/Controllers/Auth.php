<?php namespace App\Controllers;

use App\Models\UserModel; // Pastikan buat UserModel sederhana untuk tabel 'users'

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('logged_in')) return redirect()->to('/penduduk');
        return view('auth/login');
    }

    public function loginProcess()
    {
        $db = \Config\Database::connect();
        $username = trim((string) $this->request->getPost('username'));
        $password = trim((string) $this->request->getPost('password'));

        $user = $db->table('users')->getWhere(['username' => $username])->getRow();

        $isHashedPassword = false;
        $isValidPassword = false;

        if ($user) {
            $info = password_get_info($user->password);
            $isHashedPassword = isset($info['algo']) && $info['algo'] !== 0;

            if ($isHashedPassword) {
                $isValidPassword = password_verify($password, $user->password);
            } else {
                $isValidPassword = hash_equals((string)$user->password, (string)$password);
            }
        }

        if ($user && $isValidPassword) {
            // Upgrade plain-text passwords to a secure hash on first successful login.
            if (!$isHashedPassword) {
                $db->table('users')->where('username', $user->username)->update([
                    'password' => password_hash($password, PASSWORD_DEFAULT),
                ]);
            }

            session()->set([
                'username'  => $user->username,
                'nama'      => $user->nama_lengkap,
                'logged_in' => true
            ]);
            return redirect()->to('/dashboard');
        }

        return redirect()->back()->with('fail', 'Username atau Password salah!');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}