<?php

namespace App\Models;

use CodeIgniter\Model;

class ChiTietCapPhatModel extends Model
{
    protected $table            = 'chitietcapphat';
    protected $primaryKey       = 'MaChiTiet';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'MaPhieu',
        'MaTB',
        'TinhTrangCap',
        'TrangThai',
        'NgayThuHoi',
        'NguoiThuHoi',
        'TinhTrangThuHoi',
        'GhiChuThuHoi',
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [
        'MaPhieu' => 'required|integer|is_not_unique[phieucapphat.MaPhieu]',

        'MaTB' => 'required|integer|is_not_unique[thietbi.MaTB]',

        'TinhTrangCap' => 'permit_empty|max_length[100]',

        'TrangThai' => 'required|in_list[cho_ban_giao,dang_su_dung,da_thu_hoi,mat]',

        'NgayThuHoi' => 'permit_empty|valid_date[Y-m-d H:i:s]',

        'NguoiThuHoi' => 'permit_empty|integer|is_not_unique[users.MaTK]',

        'TinhTrangThuHoi' => 'permit_empty|max_length[100]',

        'GhiChuThuHoi' => 'permit_empty',
    ];
    protected $validationMessages   = [
        'MaPhieu' => [
            'required'      => 'Vui lòng xác định phiếu cấp phát.',
            'integer'       => 'Mã phiếu không hợp lệ.',
            'is_not_unique' => 'Phiếu cấp phát không tồn tại.',
        ],

        'MaTB' => [
            'required'      => 'Vui lòng chọn thiết bị.',
            'integer'       => 'Mã thiết bị không hợp lệ.',
            'is_not_unique' => 'Thiết bị không tồn tại.',
        ],

        'TinhTrangCap' => [
            'max_length' => 'Tình trạng cấp không được vượt quá 100 ký tự.',
        ],

        'TrangThai' => [
            'required' => 'Vui lòng xác định trạng thái thiết bị.',
            'in_list'  => 'Trạng thái thiết bị không hợp lệ.',
        ],

        'NgayThuHoi' => [
            'valid_date' => 'Ngày thu hồi không đúng định dạng.',
        ],

        'NguoiThuHoi' => [
            'integer'       => 'Mã người thu hồi không hợp lệ.',
            'is_not_unique' => 'Người thu hồi không tồn tại.',
        ],

        'TinhTrangThuHoi' => [
            'max_length' => 'Tình trạng thu hồi không được vượt quá 100 ký tự.',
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
