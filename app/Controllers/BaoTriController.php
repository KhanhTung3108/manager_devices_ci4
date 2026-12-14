<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class BaoTriController extends BaseController
{
    public function index()
    {
        return view('bao_tri/index',['currentPage' => 'bao-tri']);
    }
}
