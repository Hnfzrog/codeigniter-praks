<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Konten extends BaseController
{
    public function index()
    {
        echo view('header');
        echo view('view_konten');
        echo view('footer');
    }
}
