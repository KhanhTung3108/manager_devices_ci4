<?php

namespace App\Models;

use CodeIgniter\Model;

class NhanVienModel extends Model
{
    protected $table            = 'nhanvien';
    protected $primaryKey       = 'MaNV';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = ['MaTK', 'MaNhanSu', 'HoTen', 'Email', 'SDT', 'ChucVu', 'Status'];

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
    protected $validationRules = [
        'MaTK' => [
            'label' => 'Tài khoản',
            'rules' => 'permit_empty|integer|is_unique[nhanvien.MaTK,MaNV,{MaNV}]',
        ],

        'MaNhanSu' => [
            'label' => 'Mã nhân sự',
            'rules' => 'permit_empty|max_length[30]|is_unique[nhanvien.MaNhanSu,MaNV,{MaNV}]',
        ],

        'HoTen' => [
            'label' => 'Họ tên',
            'rules' => 'required|min_length[2]|max_length[100]',
        ],

        'Email' => [
            'label' => 'Email',
            'rules' => 'permit_empty|valid_email|max_length[100]|is_unique[nhanvien.Email,MaNV,{MaNV}]',
        ],

        'SDT' => [
            'label' => 'Số điện thoại',
            'rules' => 'permit_empty|max_length[20]|is_unique[nhanvien.SDT,MaNV,{MaNV}]',
        ],

        'ChucVu' => [
            'label' => 'Chức vụ',
            'rules' => 'permit_empty|max_length[100]',
        ],

        'Status' => [
            'label' => 'Trạng thái',
            'rules' => 'required|in_list[dang_lam,da_nghi]',
        ],
    ];

    protected $validationMessages = [
        'MaTK' => [
            'integer'   => 'Tài khoản không hợp lệ.',
            'is_unique' => 'Tài khoản này đã được liên kết với nhân viên khác.',
        ],

        'MaNhanSu' => [
            'max_length' => 'Mã nhân sự không được vượt quá 30 ký tự.',
            'is_unique'  => 'Mã nhân sự đã tồn tại.',
        ],

        'HoTen' => [
            'required'   => 'Vui lòng nhập họ tên nhân viên.',
            'min_length' => 'Họ tên phải có ít nhất 2 ký tự.',
            'max_length' => 'Họ tên không được vượt quá 100 ký tự.',
        ],

        'Email' => [
            'valid_email' => 'Email không đúng định dạng.',
            'max_length'  => 'Email không được vượt quá 100 ký tự.',
            'is_unique'   => 'Email đã được sử dụng.',
        ],

        'SDT' => [
            'max_length' => 'Số điện thoại không được vượt quá 20 ký tự.',
            'is_unique'  => 'Số điện thoại đã được sử dụng.',
        ],

        'ChucVu' => [
            'max_length' => 'Chức vụ không được vượt quá 100 ký tự.',
        ],

        'Status' => [
            'required' => 'Vui lòng chọn trạng thái nhân viên.',
            'in_list'  => 'Trạng thái nhân viên không hợp lệ.',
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
