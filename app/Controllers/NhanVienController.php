<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class NhanVienController extends BaseController
{
    public function index()
    {
        return view('nhan_vien/index',['currentPage' => 'nhan-vien']);
    }
}
