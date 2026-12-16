<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ThietBiModel;
use App\Models\DanhMucModel;
use App\Models\NhaCungCapModel;
use CodeIgniter\HTTP\ResponseInterface;

class ThietBiController extends BaseController
{
    protected ThietBiModel $thietBiModel;
    protected DanhMucModel $danhMucModel;
    protected NhaCungCapModel $nhaCungCapModel;

    public function __construct()
    {
        $this->thietBiModel = new ThietBiModel();
        $this->danhMucModel = new DanhMucModel();
        $this->nhaCungCapModel = new NhaCungCapModel();
    }
    public function index()
    {
        // lấy các đk lọc tìm kiếm
        $keyword = trim($this->request->getGet('keyword') ?? '');
        $category = trim($this->request->getGet('category') ?? '');
        $status = trim($this->request->getGet('status') ?? '');
        $supplier = trim($this->request->getGet('supplier') ?? '');
        $brand = trim($this->request->getGet('brand') ?? '');

        $builder = $this->thietBiModel
            ->select('thietbi.*, danhmuc.TenDanhMuc, nhacungcap.TenNCC')
            ->join('danhmuc', 'danhmuc.MaDanhMuc = thietbi.MaDanhMuc')
            ->join('nhacungcap', 'nhacungcap.MaNCC = thietbi.MaNCC', 'left');

        // tìm kiếm từ khóa 
        if ($keyword != '') {
            $builder->groupStart()
                ->like('thietbi.MaTaiSan', $keyword)
                ->orLike('thietbi.TenThietBi', $keyword)
                ->orLike('thietbi.Model', $keyword)
                ->groupEnd();
        }
        // lọc danh mục
        if ($category != '') {
            $builder->where('thietbi.MaDanhMuc', $category);
        }
        // lọc trạng thái
        if ($status != '') {
            $builder->where('thietbi.TrangThai', $status);
        }
        //lọc nhà cung cấp
        if ($supplier != '') {
            $builder->where('thietbi.MaNCC', $supplier);
        }
        //lọc thương hiệu
        if ($brand != '') {
            $builder->like('thietbi.ThuongHieu', $brand);
        }
        $deviceEdit = session()->getFlashdata('deviceEdit');
        $showEditModal = session()->getFlashdata('showEditModal') ?? false;
        $data = [
            'currentPage' => 'thiet-bi',
            'thietBi' => $builder->orderBy('thietbi.MaTB', 'DESC') -> paginate(10),
            'pager' => $this->thietBiModel->pager,
            'danhMuc' => $this->danhMucModel->findAll(),
            'nhaCungCap' => $this->nhaCungCapModel->findAll(),

            'filters' => [
                'keyword'  => $keyword,
                'category' => $category,
                'status'   => $status,
                'supplier' => $supplier,
                'brand'    => $brand,
            ],
            'device' => null,
            'deviceEdit' => $deviceEdit,
            'showEditModal' => $showEditModal,
        ];
        return view('thiet_bi/index', $data);
    }
    public function store()
    {
        $data = $this->request->getPost();

        foreach ($data as $key => $value) {
            if (is_string($value)) {
                $data[$key] = trim($value);
            }
        }
        // chuyển trường kh bắt buộc thành null
        $optionalFields = ['MaNCC', 'ThuongHieu', 'Model', 'SoSerial', 'NgayMua', 'GiaMua', 'HanBaoHanh', 'MoTa'];
        foreach ($optionalFields as $field) {
            if (($data[$field] ?? '') === '') {
                $data[$field] = null;
            }
        }

        // kiểm tra ngày mua và hạn bảo hành
        $ngayMua = $data['NgayMua'] ?? null;
        $hanBaoHanh = $data['HanBaoHanh'] ?? null;

        if (!empty($hanBaoHanh) && empty($ngayMua)) {
            return redirect()->to(base_url('thiet-bi'))
                ->withInput()
                ->with('errors', ['NgayMua' => 'Vui lòng nhập ngày mua khi có hạn bảo hành.'])
                ->with('showCreateModal', true);
        }
        if (!empty($ngayMua) && !empty($hanBaoHanh) && $hanBaoHanh < $ngayMua) {
            return redirect()->to(base_url('thiet-bi'))
                ->withInput()
                ->with('errors', ['HanBaoHanh' => 'Hạn bảo hành không được trước ngày mua.'])
                ->with('showCreateModal', true);
        }
        if (!$this->thietBiModel->insert($data)) {
            return redirect()->to(base_url('thiet-bi'))
                ->withInput()
                ->with('errors', $this->thietBiModel->errors())
                ->with('showCreateModal', true);
        }
        return redirect()->to(base_url('thiet-bi'))
            ->with('success', 'Thêm thiết bị thành công!');
    }
    public function detail($id)
    {
        $device = $this->thietBiModel
            ->select('thietbi.*, danhmuc.TenDanhMuc, nhacungcap.TenNCC')
            ->join('danhmuc', 'danhmuc.MaDanhMuc = thietbi.MaDanhMuc')
            ->join('nhacungcap', 'nhacungcap.MaNCC = thietbi.MaNCC', 'left')
            ->find($id);

        if (!$device) {
            return redirect()->to(base_url('thiet-bi'))
                ->with('error', 'Không tìm thấy thiết bị!');
        }

        // Lấy lại danh sách thiết bị
        $builder = $this->thietBiModel
            ->select('thietbi.*, danhmuc.TenDanhMuc, nhacungcap.TenNCC')
            ->join('danhmuc', 'danhmuc.MaDanhMuc = thietbi.MaDanhMuc')
            ->join('nhacungcap', 'nhacungcap.MaNCC = thietbi.MaNCC', 'left');

        $data = [
            'currentPage' => 'thiet-bi',
            'thietBi' => $builder->paginate(10),
            'pager' => $this->thietBiModel->pager,
            'danhMuc' => $this->danhMucModel->findAll(),
            'nhaCungCap' => $this->nhaCungCapModel->findAll(),
            'filters' => [
                'keyword'  => '',
                'category' => '',
                'status'   => '',
                'supplier' => '',
                'brand'    => '',
            ],
            'device' => $device,
        ];

        return view('thiet_bi/index', $data);
    }
    public function edit()
    {
        $id = $this->request->getPost('MaTB');
        if (!ctype_digit((string) $id) || (int) $id <= 0) {
            return redirect()->to(base_url('thiet-bi'))
                ->with('error', 'Mã thiết bị không hợp lệ!');
        }
        $deviceEdit = $this->thietBiModel->find($id);

        if (!$deviceEdit) {
            return redirect()->to(base_url('thiet-bi'))
                ->with('error', 'Không tìm thấy thiết bị');
        }
        $builder = $this->thietBiModel
            ->select('thietbi.*, danhmuc.TenDanhMuc, nhacungcap.TenNCC')
            ->join('danhmuc', 'danhmuc.MaDanhMuc = thietbi.MaDanhMuc')
            ->join('nhacungcap', 'nhacungcap.MaNCC = thietbi.MaNCC', 'left');

        $data = [
            'currentPage' => 'thiet-bi',
            'thietBi' => $builder->paginate(10),
            'pager' => $this->thietBiModel->pager,
            'danhMuc' => $this->danhMucModel->findAll(),
            'nhaCungCap' => $this->nhaCungCapModel->findAll(),

            'filters' => [
                'keyword'  => '',
                'category' => '',
                'status'   => '',
                'supplier' => '',
                'brand'    => '',
            ],

            'device' => null,
            'deviceEdit' => $deviceEdit,
            'showEditModal' => true
        ];
        return view('thiet_bi/index', $data);
    }

    public function update($id)
    {
        if (!ctype_digit((string) $id) || (int) $id <= 0) {
            return redirect()->to(base_url('thiet-bi'))
                ->with('error', 'Mã thiết bị không hợp lệ!');
        }

        $device = $this->thietBiModel->find($id);
        if (!$device) {
            return redirect()->to(base_url('thiet-bi'))
                ->with('error', 'Không tìm thấy thiết bị!');
        }

        $data = $this->request->getPost();
        unset($data['MaTB']);
        $stringFields = ['MaTaiSan', 'TenThietBi', 'ThuongHieu', 'Model', 'SoSerial', 'MoTa'];
        foreach ($stringFields as $field) {
            if (isset($data[$field])) {
                $data[$field] = trim($data[$field]);
            }
        }
        $optionalFields = ['MaNCC', 'ThuongHieu', 'Model', 'SoSerial', 'NgayMua', 'GiaMua', 'HanBaoHanh', 'MoTa'];
        foreach ($optionalFields as $field) {
            if (($data[$field] ?? '') === '') {
                $data[$field] = null;
            }
        }
        $errors = [];
        if (!empty($data['HanBaoHanh']) && empty($data['NgayMua'])) {
            $errors['NgayMua'] = 'Vui lòng nhập ngày mua khi có hạn bảo hành!';
        }

        if (!empty($data['NgayMua']) && !empty($data['HanBaoHanh']) && $data['HanBaoHanh'] < $data['NgayMua']) {
            $errors['HanBaoHanh'] = 'Hạn bảo hành không được trước ngày mua!';
        }

        $maintenanceExists = db_connect()
            ->table('lichsubaotri')
            ->where('MaTB', $id)
            ->countAllResults() > 0;

        if ($device['TrangThai'] === 'bao_tri' && $maintenanceExists) {
            if (($data['TrangThai'] ?? '') === 'co_san') {
                $errors['TrangThai'] = 'Thiết bị đang trong quá trình bảo trì, không thể chuyển sang trạng thái có sẵn!';
            }

            $data['TrangThai'] = 'bao_tri';
        }
        // Kiểm tra trùng mã tài sản
        $existsMaTaiSan = $this->thietBiModel
            ->where('MaTaiSan', $data['MaTaiSan'])
            ->where('MaTB !=', $id)
            ->first();

        if ($existsMaTaiSan) {
            $errors['MaTaiSan'] = 'Mã tài sản đã tồn tại.';
        }

        // Kiểm tra trùng số Serial nếu có nhập
        if (!empty($data['SoSerial'])) {
            $existsSerial = $this->thietBiModel
                ->where('SoSerial', $data['SoSerial'])
                ->where('MaTB !=', $id)
                ->first();

            if ($existsSerial) {
                $errors['SoSerial'] = 'Số Serial đã tồn tại.';
            }
        }

        if (!empty($errors)) {
            return redirect()->to(base_url('thiet-bi'))
                ->withInput()
                ->with('errors', $errors)
                ->with('deviceEdit', array_merge($device, $data))
                ->with('showEditModal', true);
        }

        if (!$this->thietBiModel->update($id, $data)) {

            $errors = $this->thietBiModel->errors();

            return redirect()->to(base_url('thiet-bi'))
                ->withInput()
                ->with('errors', $errors)
                ->with('deviceEdit', array_merge($device, $data))
                ->with('showEditModal', true);
        }
        return redirect()->to(base_url('thiet-bi'))
            ->with('success', 'Cập nhật thiết bị thành công!');
    }
    public function delete($id)
    {
        if (!ctype_digit((string) $id) || (int) $id <= 0) {
            return redirect()->to(base_url('thiet-bi'))
                ->with('error', 'Mã thiết bị không hợp lệ!');
        }
        $device = $this->thietBiModel->find($id);
        if (!$device) {
            return redirect()->to(base_url('thiet-bi'))
                ->with('error', 'Không tìm thấy thiết bị!');
        }

        if (!$this->thietBiModel->delete($id)) {
            return redirect()->to(base_url('thiet-bi'))
                ->with('error', 'Xóa thiết bị thất bại!');
        }

        return redirect()->to(base_url('thiet-bi'))
            ->with('success', 'Xóa thiết bị thành công!');
    }
}
