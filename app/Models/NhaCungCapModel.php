<?php

namespace App\Models;

use CodeIgniter\Model;

class NhaCungCapModel extends Model
{
    protected $table            = 'nhacungcap';
    protected $primaryKey       = 'MaNCC';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = ['TenNCC', 'SDT', 'Email', 'DiaChi', 'MoTa'];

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
        'TenNCC' => [
            'label' => 'Tên nhà cung cấp',
            'rules' => 'required|min_length[2]|max_length[150]|is_unique[nhacungcap.TenNCC,MaNCC,{MaNCC}]',
        ],

        'SDT' => [
            'label' => 'Số điện thoại',
            'rules' => 'permit_empty|max_length[20]|is_unique[nhacungcap.SDT,MaNCC,{MaNCC}]',
        ],

        'Email' => [
            'label' => 'Email',
            'rules' => 'permit_empty|valid_email|max_length[100]|is_unique[nhacungcap.Email,MaNCC,{MaNCC}]',
        ],

        'DiaChi' => [
            'label' => 'Địa chỉ',
            'rules' => 'permit_empty|max_length[255]',
        ],
    ];
    protected $validationMessages = [
        'TenNCC' => [
            'required'   => 'Vui lòng nhập tên nhà cung cấp.',
            'min_length' => 'Tên nhà cung cấp phải có ít nhất 2 ký tự.',
            'max_length' => 'Tên nhà cung cấp không được vượt quá 150 ký tự.',
            'is_unique'  => 'Tên nhà cung cấp đã tồn tại.',
        ],

        'SDT' => [
            'max_length' => 'Số điện thoại không được vượt quá 20 ký tự.',
            'is_unique'  => 'Số điện thoại đã được sử dụng.',
        ],

        'Email' => [
            'valid_email' => 'Email không đúng định dạng.',
            'max_length'  => 'Email không được vượt quá 100 ký tự.',
            'is_unique'   => 'Email đã được sử dụng.',
        ],

        'DiaChi' => [
            'max_length' => 'Địa chỉ không được vượt quá 255 ký tự.',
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
