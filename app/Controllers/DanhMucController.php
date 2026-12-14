<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\DanhMucModel;

class DanhMucController extends BaseController
{
    public function index()
    {
        return view('danh_muc/index', ['currentPage' => 'danh-muc']);
    }
}
