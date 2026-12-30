<?php

namespace App\Models;

use CodeIgniter\Model;

class CapPhatModel extends Model
{
    protected $table            = 'phieucapphat';
    protected $primaryKey       = 'MaPhieu';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $useSoftDeletes   = false;
    protected $protectFields    = true;

    protected $allowedFields    = [
        'MaNV',
        'NguoiCapPhat',
        'NgayCapPhat',
        'TrangThai',
        'GhiChu',
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = false;
    // protected $dateFormat    = 'datetime';
    // protected $createdField  = 'created_at';
    // protected $updatedField  = 'updated_at';
    // protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [
        'MaNV' => 'required|integer|is_not_unique[nhanvien.MaNV]',

        'NguoiCapPhat' => 'required|integer|is_not_unique[users.MaTK]',

        'NgayCapPhat' => 'permit_empty|valid_date[Y-m-d H:i:s]',

        'TrangThai' => 'required|in_list[cho_ban_giao,dang_su_dung,thu_hoi_mot_phan,da_thu_hoi,da_huy]',

        'GhiChu' => 'permit_empty|max_length[1000]',
    ];
    protected $validationMessages   = [
        'MaNV' => [
            'required'      => 'Vui lòng chọn nhân viên nhận thiết bị.',
            'integer'       => 'Mã nhân viên không hợp lệ.',
            'is_not_unique' => 'Nhân viên không tồn tại trong hệ thống.',
        ],

        'NguoiCapPhat' => [
            'required'      => 'Vui lòng xác định người cấp phát.',
            'integer'       => 'Mã người cấp phát không hợp lệ.',
            'is_not_unique' => 'Người cấp phát không tồn tại trong hệ thống.',
        ],

        'NgayCapPhat' => [
            'valid_date' => 'Ngày cấp phát không đúng định dạng.',
        ],

        'TrangThai' => [
            'required' => 'Vui lòng chọn trạng thái phiếu.',
            'in_list'  => 'Trạng thái phiếu không hợp lệ.',
        ],

        'GhiChu' => [
            'max_length' => 'Ghi chú không được vượt quá 1000 ký tự.',
        ],
    ];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // // Callbacks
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
