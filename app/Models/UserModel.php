<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'MaTK';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['UserName', 'PassWord', 'Role', 'Status'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    // protected $createdField  = 'created_at';
    // protected $updatedField  = 'updated_at';
    // protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules = [
        'UserName' => [
            'label' => 'Tên đăng nhập',
            'rules' => 'required|min_length[3]|max_length[50]',
        ],

        'PassWord' => [
            'label' => 'Mật khẩu',
            'rules' => 'required|min_length[6]|max_length[255]',
        ],

        'Role' => [
            'label' => 'Vai trò',
            'rules' => 'required|in_list[admin,employee]',
        ],

        'Status' => [
            'label' => 'Trạng thái',
            'rules' => 'required|in_list[active,inactive]',
        ],
    ];

    protected $validationMessages = [
        'UserName' => [
            'required'   => 'Vui lòng nhập tên đăng nhập.',
            'min_length' => 'Tên đăng nhập phải có ít nhất 3 ký tự.',
            'max_length' => 'Tên đăng nhập không được vượt quá 50 ký tự.',
            'is_unique'  => 'Tên đăng nhập đã tồn tại.',
        ],

        'PassWord' => [
            'required'   => 'Vui lòng nhập mật khẩu.',
            'min_length' => 'Mật khẩu phải có ít nhất 6 ký tự.',
            'max_length' => 'Mật khẩu không được vượt quá 255 ký tự.',
        ],

        'Role' => [
            'required' => 'Vui lòng chọn vai trò tài khoản.',
            'in_list'  => 'Vai trò tài khoản không hợp lệ.',
        ],

        'Status' => [
            'required' => 'Vui lòng chọn trạng thái tài khoản.',
            'in_list'  => 'Trạng thái tài khoản không hợp lệ.',
        ],
    ];

    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Validation riêng cho Insert
    public function setRulesForInsert(): self
    {
        $rules = $this->validationRules;

        $rules['UserName']['rules'] =
            'required|min_length[3]|max_length[50]|is_unique[users.UserName]';

        $this->setValidationRules($rules);

        return $this;
    }

    // Validation riêng cho Update
    public function setRulesForUpdate(): self
    {
        $rules = $this->validationRules;

        unset($rules['UserName']);
        unset($rules['PassWord']);

        return $this->setValidationRules($rules);
    }


    // Callbacks
    //     protected $allowCallbacks = true;
    //     protected $beforeInsert   = [];
    //     protected $afterInsert    = [];
    //     protected $beforeUpdate   = [];
    //     protected $afterUpdate    = [];
    //     protected $beforeFind     = [];
    //     protected $afterFind      = [];
    //     protected $beforeDelete   = [];
    //     protected $afterDelete    = [];
}
