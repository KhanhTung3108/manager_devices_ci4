<?php

namespace App\Models;

use CodeIgniter\Model;

class DanhMucModel extends Model
{
    protected $table            = 'danhmuc';
    protected $primaryKey       = 'MaDanhMuc';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = ['TenDanhMuc', 'MoTa'];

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
        'TenDanhMuc' => [
            'label' => 'Tên danh mục',
            'rules' => 'required|min_length[2]|max_length[100]|is_unique[danhmuc.TenDanhMuc,MaDanhMuc,{MaDanhMuc}]',
        ],
    ];
    protected $validationMessages = [
        'TenDanhMuc' => [
            'required'   => 'Vui lòng nhập tên danh mục.',
            'min_length' => 'Tên danh mục phải có ít nhất 2 ký tự.',
            'max_length' => 'Tên danh mục không được vượt quá 100 ký tự.',
            'is_unique'  => 'Tên danh mục đã tồn tại.',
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
