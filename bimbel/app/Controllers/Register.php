<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Users;

class Register extends BaseController
{
    public function index()
    {
        return view('view_register');
    }

    public function process()
    {
        $rules = [
            'username' => [
                'rules'  => 'required|min_length[4]|max_length[20]|is_unique[users.username]',
                'errors' => [
                    'required'   => '{field} Harus diisi',
                    'min_length' => '{field} Minimal 4 Karakter',
                    'max_length' => '{field} Maksimal 20 Karakter',
                    'is_unique'  => 'Username sudah digunakan sebelumnya',
                ],
            ],
            'email' => [
                'rules'  => 'required|valid_email|is_unique[users.email]',
                'errors' => [
                    'required'    => '{field} Harus diisi',
                    'valid_email' => '{field} harus berisi email yang valid',
                    'is_unique'   => 'Email sudah digunakan sebelumnya',
                ],
            ],
            'password' => [
                'rules'  => 'required|min_length[4]|max_length[50]',
                'errors' => [
                    'required'   => '{field} Harus diisi',
                    'min_length' => '{field} Minimal 4 Karakter',
                    'max_length' => '{field} Maksimal 50 Karakter',
                ],
            ],
            'password_conf' => [
                'rules'  => 'required|matches[password]',
                'errors' => [
                    'required' => '{field} Harus diisi',
                    'matches'  => 'Konfirmasi Password tidak sesuai dengan password',
                ],
            ],
            'name' => [
                'rules'  => 'required|min_length[4]|max_length[100]',
                'errors' => [
                    'required'   => '{field} Harus diisi',
                    'min_length' => '{field} Minimal 4 Karakter',
                    'max_length' => '{field} Maksimal 100 Karakter',
                ],
            ],
        ];

        if (! $this->validate($rules)) {
            session()->setFlashdata('error', $this->validator->listErrors());
            return redirect()->back()->withInput();
        }

        $users = new Users();
        $users->insert([
            'username' => $this->request->getVar('username'),
            'email'    => $this->request->getVar('email'),
            'password' => password_hash($this->request->getVar('password'), PASSWORD_BCRYPT),
            'name'     => $this->request->getVar('name'),
        ]);

        return redirect()->to('/login');
    }
}
