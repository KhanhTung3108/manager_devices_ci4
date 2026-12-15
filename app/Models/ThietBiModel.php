<?php

namespace App\Models;

use CodeIgniter\Model;

class ThietBiModel extends Model
{
    protected $table            = 'thietbi';
    protected $primaryKey       = 'MaTB';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'MaDanhMuc',
        'MaNCC',
        'MaTaiSan',
        'TenThietBi',
        'ThuongHieu',
        'Model',
        'SoSerial',
        'NgayMua',
        'GiaMua',
        'HanBaoHanh',
        'HinhAnh',
        'MoTa',
        'TrangThai'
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
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [
        'MaDanhMuc' => [
            'label' => 'Danh mục',
            'rules' => 'required|integer'
        ],

        'MaTaiSan' => [
            'label' => 'Mã tài sản',
            'rules' => 'required|max_length[50]|is_unique[thietbi.MaTaiSan,MaTB,{MaTB}]'
        ],

        'TenThietBi' => [
            'label' => 'Tên thiết bị',
            'rules' => 'required|min_length[2]|max_length[150]'
        ],

        'MaNCC' => [
            'label' => 'Nhà cung cấp',
            'rules' => 'permit_empty|integer'
        ],

        'ThuongHieu' => [
            'label' => 'Thương hiệu',
            'rules' => 'permit_empty|max_length[100]'
        ],

        'Model' => [
            'label' => 'Model',
            'rules' => 'permit_empty|max_length[100]'
        ],

        'SoSerial' => [
            'label' => 'Số Serial',
            'rules' => 'permit_empty|max_length[100]|is_unique[thietbi.SoSerial,MaTB,{MaTB}]'
        ],

        'GiaMua' => [
            'label' => 'Giá mua',
            'rules' => 'permit_empty|numeric|greater_than_equal_to[0]'
        ],

        'TrangThai' => [
            'label' => 'Trạng thái',
            'rules' => 'required|in_list[co_san,bao_tri,hong,da_thanh_ly]'
        ],
        'NgayMua' => [
            'label' => 'Ngày mua',
            'rules' => 'permit_empty|valid_date[Y-m-d]'
        ],

        'HanBaoHanh' => [
            'label' => 'Hạn bảo hành',
            'rules' => 'permit_empty|valid_date[Y-m-d]'
        ],
    ];
    protected $validationMessages   = [
        'MaDanhMuc' => [
            'required' => 'Vui lòng chọn danh mục.',
            'integer' => 'Danh mục không hợp lệ.'
        ],

        'MaTaiSan' => [
            'required' => 'Vui lòng nhập mã tài sản.',
            'is_unique' => 'Mã tài sản đã tồn tại.',
            'max_length' => 'Mã tài sản không được vượt quá 50 ký tự.'
        ],

        'TenThietBi' => [
            'required' => 'Vui lòng nhập tên thiết bị.',
            'min_length' => 'Tên thiết bị phải có ít nhất 2 ký tự.',
            'max_length' => 'Tên thiết bị không được vượt quá 150 ký tự.'
        ],

        'SoSerial' => [
            'is_unique' => 'Số Serial đã tồn tại.'
        ],

        'GiaMua' => [
            'numeric' => 'Giá mua phải là số.',
            'greater_than_equal_to' => 'Giá mua không được âm.'
        ],

        'TrangThai' => [
            'required' => 'Vui lòng chọn trạng thái.',
            'in_list' => 'Trạng thái không hợp lệ.'
        ],
        'NgayMua' => [
            'valid_date' => 'Sai định dạng ngày.'
        ],
        'HanBaoHanh' => [
            'valid_date' => 'Sai định dạng ngày.'
        ]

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
