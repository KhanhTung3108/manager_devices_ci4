<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class NhaCungCapController extends BaseController
{
    public function index()
    {
        return view('nha_cung_cap/index',['currentPage' => 'nha-cung-cap']);
    }
}
