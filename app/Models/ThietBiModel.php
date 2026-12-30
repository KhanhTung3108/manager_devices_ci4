<?php

namespace App\Models;

use CodeIgniter\Model;

class ThietBiModel extends Model
{
    protected $table            = 'thietbi';
    protected $primaryKey       = 'MaTB';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $useSoftDeletes = true;
    protected $deletedField  = 'deleted_at';

    protected $protectFields = true;

    protected $allowedFields = [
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
        'TrangThai',
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';


    protected $validationRules = [

        // Mã thiết bị tự tăng nên không cần nhập
        'MaTB' => [
            'label' => 'Mã thiết bị',
            'rules' => 'permit_empty|is_natural_no_zero',
        ],

        // Danh mục
        'MaDanhMuc' => [
            'label'  => 'Danh mục',
            'rules'  => 'required|is_natural_no_zero|is_not_unique[danhmuc.MaDanhMuc]',
            'errors' => [
                'required'      => 'Vui lòng chọn danh mục.',
                'is_natural_no_zero' => 'Danh mục không hợp lệ.',
                'is_not_unique' => 'Danh mục không tồn tại.',
            ],
        ],

        // Mã tài sản
        'MaTaiSan' => [
            'label'  => 'Mã tài sản',
            'rules'  => 'required|max_length[50]|regex_match[/^TB[0-9]{4}$/]|is_unique[thietbi.MaTaiSan]',
            'errors' => [
                'required'    => 'Vui lòng nhập mã tài sản.',
                'max_length'  => 'Mã tài sản không được quá 50 ký tự.',
                'regex_match' => 'Mã tài sản phải bắt đầu bằng TB, ví dụ TB0001.',
                'is_unique'   => 'Mã tài sản đã tồn tại.',
            ],
        ],

        // Tên thiết bị
        'TenThietBi' => [
            'label'  => 'Tên thiết bị',
            'rules'  => 'required|min_length[2]|max_length[150]|regex_match[/^[\p{L}\p{N}\s\-_().,&\/]+$/u]',
            'errors' => [
                'required'    => 'Vui lòng nhập tên thiết bị.',
                'min_length'  => 'Tên thiết bị phải có ít nhất 2 ký tự.',
                'max_length'  => 'Tên thiết bị không được quá 150 ký tự.',
                'regex_match' => 'Tên thiết bị chứa ký tự không hợp lệ.',
            ],
        ],

        // Nhà cung cấp
        'MaNCC' => [
            'label'  => 'Nhà cung cấp',
            'rules'  => 'permit_empty|is_natural_no_zero|is_not_unique[nhacungcap.MaNCC]',
            'errors' => [
                'is_natural_no_zero' => 'Nhà cung cấp không hợp lệ.',
                'is_not_unique'      => 'Nhà cung cấp không tồn tại.',
            ],
        ],

        // Thương hiệu
        'ThuongHieu' => [
            'label' => 'Thương hiệu',
            'rules' => 'permit_empty|max_length[100]',
        ],

        // Model thiết bị
        'Model' => [
            'label' => 'Model',
            'rules' => 'permit_empty|max_length[100]',
        ],

        // Số Serial
        'SoSerial' => [
            'label'  => 'Số Serial',
            'rules'  => 'permit_empty|max_length[100]|is_unique[thietbi.SoSerial]',
            'errors' => [
                'max_length' => 'Số Serial không được quá 100 ký tự.',
                'is_unique'  => 'Số Serial đã tồn tại.',
            ],
        ],

        // Ngày mua
        'NgayMua' => [
            'label'  => 'Ngày mua',
            'rules'  => 'permit_empty|valid_date[Y-m-d]',
            'errors' => [
                'valid_date' => 'Ngày mua không đúng định dạng.',
            ],
        ],

        // Giá mua
        'GiaMua' => [
            'label'  => 'Giá mua',
            'rules'  => 'permit_empty|numeric|greater_than_equal_to[0]',
            'errors' => [
                'numeric' => 'Giá mua phải là số.',
                'greater_than_equal_to' => 'Giá mua không được âm.',
            ],
        ],

        // Hạn bảo hành
        'HanBaoHanh' => [
            'label'  => 'Hạn bảo hành',
            'rules'  => 'permit_empty|valid_date[Y-m-d]',
            'errors' => [
                'valid_date' => 'Hạn bảo hành không đúng định dạng.',
            ],
        ],

        // Trạng thái thiết bị
        'TrangThai' => [
            'label'  => 'Trạng thái',
            'rules' => 'required|in_list[co_san,cho_ban_giao,dang_su_dung,hong,bao_tri,mat]',
            'errors' => [
                'required' => 'Vui lòng chọn trạng thái.',
                'in_list'  => 'Trạng thái không hợp lệ.',
            ],
        ],
    ];

    protected $validationMessages = [];

    protected $skipValidation = false;

    protected $cleanValidationRules = true;

    public function setRulesForInsert(): self
    {
        $rules = $this->validationRules;

        // Mã tài sản phải duy nhất
        $rules['MaTaiSan']['rules'] = 'required|max_length[50]|regex_match[/^TB[0-9]{4}$/]|is_unique[thietbi.MaTaiSan]';

        // Serial được phép bỏ trống nhưng nếu nhập phải duy nhất
        $rules['SoSerial']['rules'] = 'permit_empty|max_length[100]|is_unique[thietbi.SoSerial]';

        $this->setValidationRules($rules);

        return $this;
    }

    public function setRulesForUpdate(int $id): self
    {
        $rules = $this->validationRules;

        // Bỏ qua chính thiết bị đang cập nhật khi kiểm tra trùng
        $rules['MaTaiSan']['rules'] = "required|max_length[50]|regex_match[/^TB[0-9]{4}$/]|is_unique[thietbi.MaTaiSan,MaTB,{$id}]";

        $rules['SoSerial']['rules'] = "permit_empty|max_length[100]|is_unique[thietbi.SoSerial,MaTB,{$id}]";

        $this->setValidationRules($rules);

        return $this;
    }
}
