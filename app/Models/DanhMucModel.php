<?php

namespace App\Models;

use CodeIgniter\Model;

class DanhMucModel extends Model
{
    protected $table            = 'danhmuc';
    protected $primaryKey       = 'MaDanhMuc';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    // Soft Delete
    protected $useSoftDeletes = true;
    protected $deletedField   = 'deleted_at';

    // Fields
    protected $protectFields = true;
    protected $allowedFields = [
        'TenDanhMuc',
        'MoTa'
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    // Timestamps
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';

    // Validation
    protected $validationRules = [
        'TenDanhMuc' => [
            'label' => 'Tên danh mục',
            'rules'  => 'required|min_length[2]|max_length[100]|regex_match[/^[\p{L}\p{N}\s\-_().,&\/]+$/u]',
        ],
    ];

    protected $validationMessages = [
        'TenDanhMuc' => [
            'required'   => 'Vui lòng nhập tên danh mục.',
            'min_length' => 'Tên danh mục phải có ít nhất 2 ký tự.',
            'max_length' => 'Tên danh mục không được vượt quá 100 ký tự.',
            'is_unique'  => 'Tên danh mục đã tồn tại.',
            'regex_match' => 'Tên danh mục chứa ký tự không hợp lệ.',
        ],
    ];

    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Validation riêng cho Insert
    public function setRulesForInsert(): self
    {
        $rules = $this->validationRules;

        $rules['TenDanhMuc']['rules'] =
            'required|min_length[2]|max_length[100]|regex_match[/^[\p{L}\p{N}\s\-_().,&\/]+$/u]|is_unique[danhmuc.TenDanhMuc]';

        $this->setValidationRules($rules);

        return $this;
    }

    // Validation riêng cho Update
    public function setRulesForUpdate(int $id): self
    {
        $rules = $this->validationRules;

        $rules['TenDanhMuc']['rules'] =
            "required|min_length[2]|max_length[100]|regex_match[/^[\p{L}\p{N}\s\-_().,&\/]+$/u]|is_unique[danhmuc.TenDanhMuc,MaDanhMuc,{$id}]";

        $this->setValidationRules($rules);

        return $this;
    }
}
