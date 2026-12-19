<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BaoTriModel;
use App\Models\NhanVienModel;
use App\Models\ThietBiModel;
use CodeIgniter\HTTP\ResponseInterface;

class BaoTriController extends BaseController
{
    protected BaoTriModel $baoTriModel;
    protected ThietBiModel $thietBiModel;
    protected NhanVienModel $nhanVienModel;
    public function __construct()
    {
        $this->baoTriModel = new BaoTriModel();
        $this->thietBiModel = new ThietBiModel();
        $this->nhanVienModel = new NhanVienModel();
    }
    public function index()
    {
        $data = $this->getListData();
        $data['showCreateModal'] =  session()->getFlashdata('showCreateModal') ?? false;
        $data['baoTriEdit'] = session()->getFlashdata('baoTriEdit');
        $data['showEditModal'] = session()->getFlashdata('showEditModal') ?? false;
        return view('bao_tri/index', $data);
    }
    public function store()
    {
        $data = $this->normalizeData($this->request->getPost());

        // Trạng thái mặc định
        $data['TrangThai'] = 'cho_xu_ly';
        $data['ChiPhi'] ??= 0;
        $data['NgayHoanThanh'] = null;
        $data['KetQua'] = null;
        $data['ChiPhi'] = null;
        // Kiểm tra ngày
        $errors = $this->kiemTraNgay($data);

        // Kiểm tra dữ liệu Model
        if (!$this->baoTriModel->validate($data)) {
            $errors = array_merge($errors, $this->baoTriModel->errors());
        }

        if (!empty($errors)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $errors)
                ->with('showCreateModal', true);
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        // Thêm phiếu bảo trì
        $this->baoTriModel->insert($data);

        // Cập nhật trạng thái thiết bị
        $this->thietBiModel
            ->update($data['MaTB'], ['TrangThai' => 'bao_tri']);

        if ($db->transStatus() === false) {
            $db->transRollback();

            return redirect()->back()
                ->withInput()
                ->with('errors', ['general' => 'Thêm phiếu bảo trì thất bại.'])
                ->with('showCreateModal', true);
        }

        $db->transCommit();

        return redirect()->to(base_url('bao-tri'))
            ->with('success', 'Thêm phiếu bảo trì thành công.');
    }

    public function detail($id)
    {
        if (!$this->isValidId($id)) {
            return redirect()->to(base_url('bao-tri'))
                ->with('errors', 'Mã phiếu bảo trì không hợp lệ');
        }

        $chiTietBaoTri = $this->baoTriModel
            ->select('
        lichsubaotri.*,
        thietbi.MaTaiSan,
        thietbi.TenThietBi,
        nv_bao.HoTen AS TenNguoiBaoHong,
        nv_xu_ly.HoTen AS TenNguoiXuLy
    ')
            ->join('thietbi', 'thietbi.MaTB = lichsubaotri.MaTB')
            ->join('nhanvien AS nv_bao', 'nv_bao.MaNV = lichsubaotri.NguoiBaoHong', 'left')
            ->join('nhanvien AS nv_xu_ly', 'nv_xu_ly.MaNV = lichsubaotri.NguoiXuLy', 'left')
            ->where('lichsubaotri.MaBaoTri', $id)
            ->first();

        if (!$chiTietBaoTri) {
            return redirect()->to(base_url('bao-tri'))
                ->with('errors', 'Không tìm thấy phiếu bảo trì');
        }

        $data = $this->getListData();
        $data['chiTietBaoTri'] = $chiTietBaoTri;

        return view('bao_tri/index', $data);
    }
    public function edit()
    {
        $id = $this->request->getPost('MaBaoTri');

        if (!$this->isValidId($id)) {
            return redirect()->to(base_url('bao-tri'))
                ->with('errors', 'Mã phiếu bảo trì không hợp lệ');
        }

        $baoTriEdit = $this->baoTriModel
            ->select('
            lichsubaotri.*,
            thietbi.MaTaiSan,
            thietbi.TenThietBi
        ')
            ->join('thietbi', 'thietbi.MaTB = lichsubaotri.MaTB')
            ->find($id);

        if (!$baoTriEdit) {
            return redirect()->to(base_url('bao-tri'))
                ->with('errors', 'Không tìm thấy phiếu bảo trì');
        }

        if ($baoTriEdit['TrangThai'] !== 'cho_xu_ly') {
            return redirect()->to(base_url('bao-tri'))
                ->with('errors', 'Chỉ được sửa phiếu đang chờ xử lý');
        }

        $data = $this->getListData();

        $data['baoTriEdit'] = $baoTriEdit;
        $data['showEditModal'] = true;

        return view('bao_tri/index', $data);
    }
    public function update($id)
    {
        if (!$this->isValidId($id)) {
            return redirect()->to(base_url('bao-tri'))
                ->with('errors', 'Mã phiếu bảo trì không hợp lệ');
        }

        $baoTri = $this->baoTriModel->find($id);

        if (!$baoTri) {
            return redirect()->to(base_url('bao-tri'))
                ->with('errors', 'Không tìm thấy phiếu bảo trì');
        }

        if ($baoTri['TrangThai'] !== 'cho_xu_ly') {
            return redirect()->to(base_url('bao-tri'))
                ->with('errors', 'Chỉ được sửa phiếu đang chờ xử lý');
        }

        $data = $this->normalizeData($this->request->getPost());

        // Không cho phép thay đổi thiết bị và trạng thái
        unset($data['MaBaoTri'], $data['MaTB'], $data['TrangThai']);

        // Kiểm tra ngày
        $errors = $this->kiemTraNgay(array_merge($baoTri, $data));


        if (!$this->baoTriModel->validate($data)) {
            $errors = array_merge($errors, $this->baoTriModel->errors());
        }

        if (!empty($errors)) {
            return redirect()->to(base_url('bao-tri'))
                ->withInput()
                ->with('errors', $errors)
                ->with('baoTriEdit', $data)
                ->with('showEditModal', true);
        }

        if (!$this->baoTriModel->update($id, $data)) {
            return redirect()->to(base_url('bao-tri'))
                ->withInput()
                ->with('errors', $this->baoTriModel->errors())
                ->with('baoTriEdit', $data)
                ->with('showEditModal', true);
        }

        return redirect()->to(base_url('bao-tri'))
            ->with('success', 'Cập nhật phiếu bảo trì thành công!');
    }
    public function delete($id)
    {
        if (!$this->isValidId($id)) {
            return redirect()->to(base_url('bao-tri'))
                ->with('errors', 'Mã phiếu bảo trì không hợp lệ.');
        }

        $baoTri = $this->baoTriModel->find($id);

        if (!$baoTri) {
            return redirect()->to(base_url('bao-tri'))
                ->with('errors', 'Không tìm thấy phiếu bảo trì.');
        }

        if ($baoTri['TrangThai'] !== 'cho_xu_ly') {
            return redirect()->to(base_url('bao-tri'))
                ->with('errors', 'Chỉ được hủy phiếu đang chờ xử lý.');
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        // Chuyển phiếu bảo trì thành đã hủy
        $this->baoTriModel->update($id, [
            'TrangThai' => 'da_huy'
        ]);

        // Chuyển thiết bị về trạng thái có sẵn
        $this->thietBiModel->update($baoTri['MaTB'], [
            'TrangThai' => 'co_san'
        ]);

        if ($db->transStatus() === false) {
            $db->transRollback();

            return redirect()->to(base_url('bao-tri'))
                ->with('errors', 'Hủy phiếu bảo trì thất bại.');
        }

        $db->transCommit();

        return redirect()->to(base_url('bao-tri'))
            ->with('success', 'Hủy phiếu bảo trì thành công.');
    }


    /// XỬ LÝ BẢO TRÌ 

    public function xuLy()
    {
        $data = $this->getListDataXuLy();

        $data['currentPage'] = 'xu-ly-bao-tri';
        $data['errors'] = session()->getFlashdata('errors') ?? [];
        $data['showCompleteModal'] = session()->getFlashdata('showCompleteModal') ?? false;

        return view('bao_tri/xu_ly', $data);
    }


    public function tiepNhan()
    {
        $maBaoTri = $this->request->getPost('MaBaoTri');
        $nguoiXuLy = $this->request->getPost('NguoiXuLy');

        // Kiểm tra mã phiếu
        if (!$this->isValidId($maBaoTri)) {
            return redirect()->back()
                ->with('error', 'Mã phiếu bảo trì không hợp lệ.');
        }

        // Kiểm tra phiếu tồn tại
        $baoTri = $this->baoTriModel->find($maBaoTri);

        if (!$baoTri) {
            return redirect()->back()
                ->with('error', 'Phiếu bảo trì không tồn tại.');
        }

        // Chỉ tiếp nhận phiếu đang chờ xử lý
        if ($baoTri['TrangThai'] !== 'cho_xu_ly') {
            return redirect()->back()
                ->with('error', 'Phiếu bảo trì không ở trạng thái chờ xử lý.');
        }

        // Nếu phiếu chưa có người xử lý thì phải chọn nhân viên
        if (empty($baoTri['NguoiXuLy'])) {

            if (!$this->isValidId($nguoiXuLy)) {
                return redirect()->back()
                    ->with('error', 'Vui lòng chọn nhân viên tiếp nhận.');
            }

            // Kiểm tra nhân viên kỹ thuật
            $nhanVien = $this->nhanVienModel
                ->where('MaNV', $nguoiXuLy)
                ->where('Status', 'dang_lam')
                ->where('ChucVu', 'Kỹ thuật viên')
                ->first();

            if (!$nhanVien) {
                return redirect()->back()
                    ->with('error', 'Nhân viên tiếp nhận không hợp lệ.');
            }

            $baoTri['NguoiXuLy'] = $nguoiXuLy;
        }

        // Cập nhật phiếu bảo trì
        $this->baoTriModel->builder()
            ->where('MaBaoTri', $maBaoTri)
            ->where('TrangThai', 'cho_xu_ly')
            ->update([
                'NguoiXuLy' => $baoTri['NguoiXuLy'],
                'TrangThai' => 'dang_xu_ly'
            ]);

        return redirect()->to(base_url('xu-ly-bao-tri'))
            ->with('success', 'Tiếp nhận phiếu bảo trì thành công.');
    }

    public function hoanThanh()
    {
        $maBaoTri = $this->request->getPost('MaBaoTri');

        if (!$this->isValidId($maBaoTri)) {
            return redirect()->to(base_url('xu-ly-bao-tri'))
                ->with('error', 'Mã phiếu bảo trì không hợp lệ.');
        }

        $baoTri = $this->baoTriModel->find($maBaoTri);

        if (!$baoTri) {
            return redirect()->to(base_url('xu-ly-bao-tri'))
                ->with('error', 'Không tìm thấy phiếu bảo trì.');
        }

        if ($baoTri['TrangThai'] !== 'dang_xu_ly') {
            return redirect()->to(base_url('xu-ly-bao-tri'))
                ->with('error', 'Phiếu bảo trì không ở trạng thái đang xử lý.');
        }

        $data = $this->normalizeData([
            'NgayHoanThanh' => $this->request->getPost('NgayHoanThanh'),
            'KetQua'        => $this->request->getPost('KetQua'),
            'ChiPhi'        => $this->request->getPost('ChiPhi'),
            'TrangThai'     => 'hoan_thanh',
        ]);

        $errors = [];

        if (empty($data['KetQua'])) {
            $errors['KetQua'] = 'Vui lòng nhập kết quả bảo trì.';
        }

        $errors = array_merge(
            $errors,
            $this->kiemTraNgay(array_merge($baoTri, $data))
        );

        $validateData = array_merge($baoTri, $data);

        if (!$this->baoTriModel->validate($validateData)) {
            $errors = array_merge($errors, $this->baoTriModel->errors());
        }

        if (!empty($errors)) {
            return redirect()->to(base_url('xu-ly-bao-tri'))
                ->withInput()
                ->with('errors', $errors)
                ->with('showCompleteModal', true);
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        $updateBaoTri = $this->baoTriModel->builder()
            ->where('MaBaoTri', $maBaoTri)
            ->where('TrangThai', 'dang_xu_ly')
            ->update($data);

        $updateThietBi = $this->thietBiModel->builder()
            ->where('MaTB', $baoTri['MaTB'])
            ->update([
                'TrangThai' => 'co_san'
            ]);

        if (!$updateBaoTri || !$updateThietBi || !$db->transStatus()) {
            $db->transRollback();

            return redirect()->to(base_url('xu-ly-bao-tri'))
                ->withInput()
                ->with('error', 'Hoàn thành bảo trì thất bại.');
        }

        $db->transCommit();

        return redirect()->to(base_url('xu-ly-bao-tri'))
            ->with('success', 'Hoàn thành bảo trì thành công.');
    }

    // ham dung chung                                                         
    private function isValidId($id): bool
    {
        return ctype_digit((string) $id) && (int) $id > 0;
    }
    private function normalizeData(array $data): array
    {
        // Loại bỏ khoảng trắng đầu và cuối
        foreach ($data as $key => $value) {
            if (is_string($value)) {
                $data[$key] = trim($value);
            }
        }

        // Các trường không bắt buộc
        $optionalFields = [
            'NguoiBaoHong',
            'NguoiXuLy',
            'NgayHoanThanh',
            'ChiPhi',
            'NoiDung',
            'KetQua',
        ];

        // Chuyển chuỗi rỗng thành NULL
        foreach ($optionalFields as $field) {
            if (($data[$field] ?? '') === '') {
                $data[$field] = null;
            }
        }

        return $data;
    }
    private function getListData(): array
    {
        return [
            'currentPage' => 'bao-tri',

            'baoTri' => $this->baoTriModel
                ->select('
                lichsubaotri.*,
                thietbi.MaTaiSan,
                thietbi.TenThietBi,
                nv_bao.HoTen AS TenNguoiBaoHong,
                nv_xu_ly.HoTen AS TenNguoiXuLy
            ')
                ->join('thietbi', 'thietbi.MaTB = lichsubaotri.MaTB')
                ->join('nhanvien AS nv_bao', 'nv_bao.MaNV = lichsubaotri.NguoiBaoHong', 'left')
                ->join('nhanvien AS nv_xu_ly', 'nv_xu_ly.MaNV = lichsubaotri.NguoiXuLy', 'left')
                ->orderBy('lichsubaotri.MaBaoTri', 'DESC')
                ->paginate(10),

            'devices' => $this->thietBiModel
                ->select('MaTB, MaTaiSan, TenThietBi')
                ->where('TrangThai', 'co_san')
                ->findAll(),

            'employees' => $this->nhanVienModel
                ->where('Status', 'dang_lam')
                ->findAll(),

            'technicians' => $this->nhanVienModel
                ->where('Status', 'dang_lam')
                ->where('ChucVu', 'Kỹ thuật viên')
                ->findAll(),

            'pager' => $this->baoTriModel->pager,
        ];
    }
    private function kiemTraNgay(array $data): array
    {
        $errors = [];

        $ngayBaoTri = $data['NgayBaoTri'] ?? null;
        $ngayHoanThanh = $data['NgayHoanThanh'] ?? null;
        $trangThai = $data['TrangThai'] ?? null;
        $ngayHienTai = date('Y-m-d');

        // Ngày bảo trì không được lớn hơn ngày hiện tại
        if (!empty($ngayBaoTri) && $ngayBaoTri > $ngayHienTai) {
            $errors['NgayBaoTri'] =
                'Ngày bảo trì không được lớn hơn ngày hiện tại.';
        }

        // Ngày hoàn thành không được trước ngày bảo trì
        if (
            !empty($ngayBaoTri) && !empty($ngayHoanThanh)
            && $ngayHoanThanh < $ngayBaoTri
        ) {
            $errors['NgayHoanThanh'] =
                'Ngày hoàn thành không được trước ngày bảo trì.';
        }

        // Phiếu hoàn thành bắt buộc có ngày hoàn thành
        if ($trangThai === 'hoan_thanh' && empty($ngayHoanThanh)) {
            $errors['NgayHoanThanh'] =
                'Vui lòng nhập ngày hoàn thành.';
        }

        // Ngày hoàn thành không được lớn hơn ngày hiện tại
        if (!empty($ngayHoanThanh) && $ngayHoanThanh > $ngayHienTai) {
            $errors['NgayHoanThanh'] =
                'Ngày hoàn thành không được lớn hơn ngày hiện tại.';
        }

        // Phiếu chưa hoàn thành không được có ngày hoàn thành
        if ($trangThai !== 'hoan_thanh' && !empty($ngayHoanThanh)) {
            $errors['NgayHoanThanh'] =
                'Chỉ được có ngày hoàn thành khi phiếu đã hoàn thành.';
        }

        return $errors;
    }
    private function getListDataXuLy(): array
    {
        // Hàm tạo truy vấn danh sách phiếu bảo trì
        $getQuery = function () {
            return $this->baoTriModel
                ->select('
                lichsubaotri.*,
                thietbi.MaTaiSan,
                thietbi.TenThietBi,
                nv_bao.HoTen AS TenNguoiBaoHong,
                nv_xu_ly.HoTen AS TenNguoiXuLy
            ')
                ->join('thietbi', 'thietbi.MaTB = lichsubaotri.MaTB')
                ->join(
                    'nhanvien AS nv_bao',
                    'nv_bao.MaNV = lichsubaotri.NguoiBaoHong',
                    'left'
                )
                ->join(
                    'nhanvien AS nv_xu_ly',
                    'nv_xu_ly.MaNV = lichsubaotri.NguoiXuLy',
                    'left'
                );
        };

        // Phiếu chờ xử lý
        $baoTriChoXuLy = $getQuery()
            ->where('lichsubaotri.TrangThai', 'cho_xu_ly')
            ->orderBy('lichsubaotri.MaBaoTri', 'DESC')
            ->findAll();

        // Phiếu đang xử lý
        $baoTriDangXuLy = $getQuery()
            ->where('lichsubaotri.TrangThai', 'dang_xu_ly')
            ->orderBy('lichsubaotri.MaBaoTri', 'DESC')
            ->findAll();

        // Nhân viên kỹ thuật đang làm việc
        $nhanVienKyThuat = $this->nhanVienModel
            ->where('Status', 'dang_lam')
            ->where('ChucVu', 'Kỹ thuật viên')
            ->findAll();

        return [
            'baoTriChoXuLy'   => $baoTriChoXuLy,
            'baoTriDangXuLy'  => $baoTriDangXuLy,
            'nhanVienKyThuat' => $nhanVienKyThuat,
        ];
    }
}
