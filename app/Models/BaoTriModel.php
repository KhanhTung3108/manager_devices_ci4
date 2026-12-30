<?php

namespace App\Models;

use CodeIgniter\Model;

class BaoTriModel extends Model
{
    protected $table            = 'lichsubaotri';
    protected $primaryKey       = 'MaBaoTri';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'MaTB',
        'NguoiBaoHong',
        'NguoiXuLy',
        'LoaiBaoTri',
        'NoiDung',
        'NgayBaoTri',
        'NgayHoanThanh',
        'ChiPhi',
        'TrangThai',
        'KetQua',
        'TrangThaiTruocBaoTri',
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    // protected array $casts = [];
    // protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    // protected $createdField  = 'created_at';
    // protected $updatedField  = 'updated_at';
    // protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules = [
        'MaTB' => [
            'label' => 'Thiết bị',
            'rules' => 'required|integer',
        ],

        'NguoiBaoHong' => [
            'label' => 'Người báo hỏng',
            'rules' => 'required|integer',
        ],

        'NguoiXuLy' => [
            'label' => 'Người xử lý',
            'rules' => 'permit_empty|integer',
        ],

        'LoaiBaoTri' => [
            'label' => 'Loại bảo trì',
            'rules' => 'required|in_list[sua_chua,bao_duong]',
        ],

        'NoiDung' => [
            'label' => 'Nội dung bảo trì',
            'rules' => 'required',
        ],

        'NgayBaoTri' => [
            'label' => 'Ngày bảo trì',
            'rules' => 'required|valid_date[Y-m-d]',
        ],

        'NgayHoanThanh' => [
            'label' => 'Ngày hoàn thành',
            'rules' => 'permit_empty|valid_date[Y-m-d]',
        ],

        'ChiPhi' => [
            'label' => 'Chi phí',
            'rules' => 'permit_empty|numeric|greater_than_equal_to[0]',
        ],

        'TrangThai' => [
            'label' => 'Trạng thái',
            'rules' => 'required|in_list[cho_xu_ly,dang_xu_ly,hoan_thanh,da_huy]',
        ],

        'KetQua' => [
            'label' => 'Kết quả bảo trì',
            'rules' => 'permit_empty',
        ],
    ];

    protected $validationMessages = [
        'MaTB' => [
            'required' => 'Vui lòng chọn thiết bị.',
            'integer'  => 'Thiết bị không hợp lệ.',
        ],

        'NguoiBaoHong' => [
            'integer' => 'Người báo hỏng không hợp lệ.',
            'required' => 'Vui lòng chọn người báo hỏng',
        ],

        'NguoiXuLy' => [
            'integer' => 'Người xử lý không hợp lệ.',
        ],

        'LoaiBaoTri' => [
            'required' => 'Vui lòng chọn loại bảo trì.',
            'in_list'  => 'Loại bảo trì không hợp lệ.',
        ],

        'NgayBaoTri' => [
            'required'   => 'Vui lòng chọn ngày bảo trì.',
            'valid_date' => 'Ngày bảo trì không đúng định dạng.',
        ],

        'NgayHoanThanh' => [
            'valid_date' => 'Ngày hoàn thành không đúng định dạng.',
        ],

        'ChiPhi' => [
            'numeric'                 => 'Chi phí phải là số.',
            'greater_than_equal_to'   => 'Chi phí không được âm.',
        ],

        'TrangThai' => [
            'required' => 'Vui lòng chọn trạng thái bảo trì.',
            'in_list'  => 'Trạng thái bảo trì không hợp lệ.',
        ],
        'NoiDung' => [
            'required' => 'Vui lòng nhập nội dung bảo trì.',
        ],
    ];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    // protected $allowCallbacks = true;
    // protected $beforeInsert   = [];
    // protected $afterInsert    = [];
    // protected $beforeUpdate   = [];
    // protected $afterUpdate    = [];
    // protected $beforeFind     = [];
    // protected $afterFind      = [];
    // protected $beforeDelete   = [];
    // protected $afterDelete    = [];
}
