<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class ThietBiController extends BaseController
{
    public function index()
    {
        return view('thiet_bi/index',['currentPage' => 'thiet-bi']);
    }
}
