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

        'MaNhanSu' => [
            'label' => 'Mã nhân sự',
            'rules' => 'required|regex_match[/^NS[0-9]{4}$/]',
        ],

        'HoTen' => [
            'label' => 'Họ tên',
            'rules'  => 'required|min_length[2]|max_length[100]|regex_match[/^[\p{L}\s]+$/u]',
        ],

        'SDT' => [
            'label' => 'Số điện thoại',
            'rules' => 'required|max_length[20]|regex_match[/^0[0-9]{9}$/]',
        ],

        'Email' => [
            'label' => 'Email',
            'rules' => 'required|valid_email|max_length[100]',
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
        'MaNhanSu' => [
            'required' => 'Vui lòng nhập mã nhân sự',
            'regex_match' => 'Mã nhân sự phải bắt đầu bằng NS + 4 số',
            'is_unique'  => 'Mã nhân sự đã tồn tại.',
        ],

        'HoTen' => [
            'required'   => 'Vui lòng nhập họ tên nhân viên.',
            'min_length' => 'Họ tên phải có ít nhất 2 ký tự.',
            'max_length' => 'Họ tên không được vượt quá 100 ký tự.',
            'regex_match' => 'Họ tên chỉ được chứa chữ cái và khoảng trắng.',
        ],

        'SDT' => [
            'required'    => 'Vui lòng nhập số điện thoại.',
            'max_length'  => 'Số điện thoại không được vượt quá 20 ký tự.',
            'regex_match' => 'Số điện thoại phải bắt đầu bằng 0 và có đúng 10 chữ số.',
            'is_unique'   => 'Số điện thoại đã được sử dụng.',
        ],

        'Email' => [
            'required'    => 'Vui lòng nhập Email.',
            'valid_email' => 'Email không đúng định dạng.',
            'max_length'  => 'Email không được vượt quá 100 ký tự.',
            'is_unique'   => 'Email đã được sử dụng.',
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

    // Validation riêng cho Insert
    public function setRulesForInsert(): self
    {
        $rules = $this->validationRules;

        $rules['MaNhanSu']['rules'] =
            'required|regex_match[/^NS[0-9]{4}$/]|is_unique[nhanvien.MaNhanSu]';

        $rules['SDT']['rules'] =
            'required|max_length[20]|regex_match[/^0[0-9]{9}$/]|is_unique[nhanvien.SDT]';

        $rules['Email']['rules'] =
            'required|valid_email|max_length[100]|is_unique[nhanvien.Email]';

        $this->setValidationRules($rules);

        return $this;
    }

    // Validation riêng cho Update
    public function setRulesForUpdate(int $id): self
    {
        $rules = $this->validationRules;

        $rules['MaNhanSu']['rules'] =
            "required|regex_match[/^NS[0-9]{4}$/]|is_unique[nhanvien.MaNhanSu,MaNV,{$id}]";

        $rules['SDT']['rules'] =
            "required|max_length[20]|regex_match[/^0[0-9]{9}$/]|is_unique[nhanvien.SDT,MaNV,{$id}]";

        $rules['Email']['rules'] =
            "required|valid_email|max_length[100]|is_unique[nhanvien.Email,MaNV,{$id}]";

        $this->setValidationRules($rules);

        return $this;
    }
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
