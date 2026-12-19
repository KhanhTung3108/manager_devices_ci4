<?php

namespace App\Controllers;

use App\Models\ThietBiModel;
use App\Models\BaoTriModel;

class Home extends BaseController
{
    protected ThietBiModel $thietBiModel;
    protected BaoTriModel $baoTriModel;

    public function __construct()
    {
        $this->thietBiModel = new ThietBiModel();
        $this->baoTriModel = new BaoTriModel();
    }

    public function index()
    {
        $data = [
            'currentPage' => 'dashboard',

            // Thống kê thiết bị
            'tongThietBi' => $this->thietBiModel->countAllResults(),
            'thietBiCoSan' => $this->thietBiModel
                ->where('TrangThai', 'co_san')
                ->countAllResults(),
            'thietBiBaoTri' => $this->thietBiModel
                ->where('TrangThai', 'bao_tri')
                ->countAllResults(),

            // Thống kê phiếu bảo trì
            'baoTriChoDuyet' => $this->baoTriModel
                ->where('TrangThai', 'cho_xu_ly')
                ->countAllResults(),
            'baoTriDangXuLy' => $this->baoTriModel
                ->where('TrangThai', 'dang_xu_ly')
                ->countAllResults(),
            'baoTriHoanThanh' => $this->baoTriModel
                ->where('TrangThai', 'hoan_thanh')
                ->countAllResults(),
        ];

        return view('dashboard/index', $data);
    }
}