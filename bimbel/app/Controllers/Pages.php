<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Pages extends BaseController
{
    public function index()
    {
        $profile = [
            'nama' => 'Hanif Abdillah Kuswanto',
            'nim' => '241110030',
            'prodi' => 'Informatika',
            'kampus' => 'Universitas Mercu Buana Yogyakarta',
            'email' => 'younghans532@gmail.com',
            'hobi' => 'Main Game, Nonton Anime, dan Ngoding',
        ];

        return view('profile', $profile);
    }
}
