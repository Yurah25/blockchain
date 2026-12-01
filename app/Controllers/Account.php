<?php
namespace App\Controllers;

use App\Models\UserModel;

class Account extends BaseController
{
    public function password()
    {
        return view('auth/change_password', ['title' => 'Ganti Password']);
    }

    public function updatePassword()
    {
        $rules = [
            'current_password' => 'required',
            'new_password' => 'required|min_length[10]|max_length[72]',
            'confirm_password' => 'required|matches[new_password]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $users = new UserModel();
        $user = $users->find((int) session()->get('user_id'));
        if (! $user || ! password_verify((string) $this->request->getPost('current_password'), $user['password_hash'])) {
            return redirect()->back()->with('error', 'Password saat ini tidak sesuai.');
        }

        $users->update((int) $user['id'], ['password_hash' => password_hash((string) $this->request->getPost('new_password'), PASSWORD_DEFAULT)]);
        session()->regenerate();
        return redirect()->to(site_url('account/password'))->with('success', 'Password berhasil diperbarui.');
    }
}
