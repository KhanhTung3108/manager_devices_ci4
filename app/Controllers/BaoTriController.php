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

    $role = session()->get('Role');

    if ($role === 'employee') {

      $maTK = session()->get('MaTK');

      if (empty($maTK)) {
        return redirect()->to(base_url('login'))
          ->with('error', 'Phiên đăng nhập không hợp lệ.');
      }

      $nhanVien = $this->nhanVienModel
        ->where('MaTK', $maTK)
        ->where('Status', 'dang_lam')
        ->first();

      if (!$nhanVien) {
        return redirect()->back()
          ->with('error', 'Không tìm thấy thông tin nhân viên hoặc tài khoản đã ngừng hoạt động.');
      }

      $data['NguoiBaoHong'] = $maTK;
    } elseif ($role === 'admin') {

      if (empty($data['NguoiBaoHong'])) {
        return redirect()->back()
          ->withInput()
          ->with('errors', [
            'NguoiBaoHong' => 'Vui lòng chọn người báo hỏng.'
          ])
          ->with('showCreateModal', true);
      }

      $nhanVien = $this->nhanVienModel
        ->where('MaTK', $data['NguoiBaoHong'])
        ->where('Status', 'dang_lam')
        ->first();

      if (!$nhanVien) {
        return redirect()->back()
          ->withInput()
          ->with('errors', [
            'NguoiBaoHong' => 'Người báo hỏng không hợp lệ hoặc đã ngừng làm việc.'
          ])
          ->with('showCreateModal', true);
      }
    } else {

      return redirect()->to(base_url('bao-tri'))
        ->with('error', 'Bạn không có quyền thực hiện thao tác này.');
    }

    $data['TrangThai'] = 'cho_xu_ly';
    $data['NgayHoanThanh'] = null;
    $data['KetQua'] = null;
    $data['ChiPhi'] = null;
    $data['NguoiXuLy'] = null;

    if (empty($data['MaTB']) || !$this->isValidId($data['MaTB'])) {
      return redirect()->back()
        ->withInput()
        ->with('errors', [
          'MaTB' => 'Vui lòng chọn thiết bị hợp lệ.'
        ])
        ->with('showCreateModal', true);
    }

    $thietBi = $this->thietBiModel
      ->where('MaTB', $data['MaTB'])
      ->whereIn('TrangThai', ['co_san', 'hong'])
      ->first();

    if (!$thietBi) {
      return redirect()->back()
        ->withInput()
        ->with('errors', [
          'MaTB' => 'Thiết bị không tồn tại hoặc không đủ điều kiện bảo trì.'
        ])
        ->with('showCreateModal', true);
    }

    $data['TrangThaiTruocBaoTri'] = $thietBi['TrangThai'];

    $errors = $this->kiemTraNgay($data);

    if (!$this->baoTriModel->validate($data)) {
      $errors = array_merge(
        $errors,
        $this->baoTriModel->errors()
      );
    }

    if (!empty($errors)) {
      return redirect()->back()
        ->withInput()
        ->with('errors', $errors)
        ->with('showCreateModal', true);
    }

    $db = \Config\Database::connect();
    $db->transBegin();

    try {

      $maBaoTri = $this->baoTriModel->insert($data);

      if (!$maBaoTri) {
        $errors = $this->baoTriModel->errors();
        throw new \RuntimeException(implode(', ', $errors));
      }

      // Cập nhật trạng thái thiết bị
      $updated = $this->thietBiModel
        ->where('MaTB', $data['MaTB'])
        ->whereIn('TrangThai', ['co_san', 'hong'])
        ->set(['TrangThai' => 'bao_tri'])
        ->update();

      if (!$updated || $this->thietBiModel->affectedRows() !== 1) {
        throw new \RuntimeException(
          'Không thể cập nhật trạng thái thiết bị.'
        );
      }

      // Kiểm tra transaction
      if ($db->transStatus() === false) {
        throw new \RuntimeException('Transaction thất bại.');
      }

      $db->transCommit();

      return redirect()->to(base_url('bao-tri'))
        ->with('success', 'Thêm phiếu bảo trì thành công.');
    } catch (\Throwable $e) {

      $db->transRollback();

      log_message(
        'error',
        'Lỗi thêm phiếu bảo trì: ' . $e->getMessage()
      );

      return redirect()->back()
        ->withInput()
        ->with('error', 'Thêm phiếu bảo trì thất bại. Vui lòng thử lại.')
        ->with('showCreateModal', true);
    }
  }

  public function detail($id)
  {
    if (!$this->isValidId($id)) {
      return redirect()->to(base_url('bao-tri'))
        ->with('error', 'Mã phiếu bảo trì không hợp lệ');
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
      ->join('nhanvien AS nv_bao', 'nv_bao.MaTK = lichsubaotri.NguoiBaoHong', 'left')
      ->join('nhanvien AS nv_xu_ly', 'nv_xu_ly.MaNV = lichsubaotri.NguoiXuLy', 'left')
      ->where('lichsubaotri.MaBaoTri', $id)
      ->first();

    if (!$chiTietBaoTri) {
      return redirect()->to(base_url('bao-tri'))
        ->with('error', 'Không tìm thấy phiếu bảo trì');
    }
    if (!$this->canManageMaintenance($chiTietBaoTri)) {
      return redirect()->to(base_url('bao-tri'))
        ->with('error', 'Bạn không có quyền xem phiếu bảo trì này.');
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
        ->with('error', 'Mã phiếu bảo trì không hợp lệ');
    }

    $baoTriEdit = $this->baoTriModel
      ->select('
        lichsubaotri.*,
        thietbi.MaTaiSan,
        thietbi.TenThietBi,
        nv_bao.HoTen AS TenNguoiBaoHong
    ')
      ->join('thietbi', 'thietbi.MaTB = lichsubaotri.MaTB')
      ->join('nhanvien AS nv_bao', 'nv_bao.MaTK = lichsubaotri.NguoiBaoHong', 'left')
      ->find($id);

    if (!$baoTriEdit) {
      return redirect()->to(base_url('bao-tri'))
        ->with('error', 'Không tìm thấy phiếu bảo trì');
    }

    if (!$this->canManageMaintenance($baoTriEdit)) {
      return redirect()->to(base_url('bao-tri'))
        ->with('error', 'Bạn không có quyền sửa phiếu bảo trì này.');
    }

    if ($baoTriEdit['TrangThai'] !== 'cho_xu_ly') {
      return redirect()->to(base_url('bao-tri'))
        ->with('error', 'Chỉ được sửa phiếu đang chờ xử lý');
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
        ->with('error', 'Không tìm thấy phiếu bảo trì');
    }
    if (!$this->canManageMaintenance($baoTri)) {
      return redirect()->to(base_url('bao-tri'))
        ->with('error', 'Bạn không có quyền sửa phiếu bảo trì này.');
    }
    if ($baoTri['TrangThai'] !== 'cho_xu_ly') {
      return redirect()->to(base_url('bao-tri'))
        ->with('error', 'Chỉ được sửa phiếu đang chờ xử lý');
    }

    $data = $this->normalizeData($this->request->getPost());

    // Không cho phép thay đổi thiết bị và trạng thái
    unset(
      $data['MaBaoTri'],
      $data['MaTB'],
      $data['TrangThai'],
      $data['NguoiBaoHong'],
      $data['NguoiXuLy'],
      $data['NgayHoanThanh'],
      $data['ChiPhi'],
      $data['KetQua']
    );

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
        ->with('error', 'Mã phiếu bảo trì không hợp lệ.');
    }

    $baoTri = $this->baoTriModel->find($id);

    if (!$baoTri) {
      return redirect()->to(base_url('bao-tri'))
        ->with('error', 'Không tìm thấy phiếu bảo trì.');
    }
    if (!$this->canManageMaintenance($baoTri)) {
      return redirect()->to(base_url('bao-tri'))
        ->with('error', 'Bạn không có quyền hủy phiếu bảo trì này.');
    }

    if ($baoTri['TrangThai'] !== 'cho_xu_ly') {
      return redirect()->to(base_url('bao-tri'))
        ->with('error', 'Chỉ được hủy phiếu đang chờ xử lý.');
    }

    $trangThaiCu = $baoTri['TrangThaiTruocBaoTri'] ?? null;

    if (!in_array($trangThaiCu, ['co_san', 'hong'], true)) {
      return redirect()->to(base_url('bao-tri'))
        ->with('error', 'Không xác định được trạng thái thiết bị trước bảo trì.');
    }

    $db = \Config\Database::connect();
    $db->transBegin();

    try {
      // Chuyển phiếu bảo trì thành đã hủy
      $updatedBaoTri = $this->baoTriModel->builder()
        ->where('MaBaoTri', $id)
        ->where('TrangThai', 'cho_xu_ly')
        ->update([
          'TrangThai' => 'da_huy'
        ]);

      if (!$updatedBaoTri || $db->affectedRows() !== 1) {
        throw new \RuntimeException('Không thể cập nhật phiếu bảo trì.');
      }

      // Khôi phục trạng thái thiết bị
      $updatedThietBi = $this->thietBiModel->builder()
        ->where('MaTB', $baoTri['MaTB'])
        ->where('TrangThai', 'bao_tri')
        ->update([
          'TrangThai' => $trangThaiCu
        ]);

      if (!$updatedThietBi || $db->affectedRows() !== 1) {
        throw new \RuntimeException('Không thể khôi phục trạng thái thiết bị.');
      }

      if ($db->transStatus() === false) {
        throw new \RuntimeException('Transaction thất bại.');
      }

      $db->transCommit();

      return redirect()->to(base_url('bao-tri'))
        ->with('success', 'Hủy phiếu bảo trì thành công.');
    } catch (\Throwable $e) {
      $db->transRollback();

      return redirect()->to(base_url('bao-tri'))
        ->with('error', 'Hủy phiếu bảo trì thất bại. Vui lòng thử lại.');
    }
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
    $trangThaiThietBi = $this->request->getPost('TrangThaiThietBi');
    $trangThaiHopLe = ['co_san', 'hong', 'mat'];


    $errors = [];
    if (!in_array($trangThaiThietBi, $trangThaiHopLe, true)) {
      $errors['TrangThaiThietBi'] = 'Vui lòng chọn trạng thái thiết bị hợp lệ.';
    }
    
    if (empty($data['NgayHoanThanh'])) {
      $errors['NgayHoanThanh'] = 'Vui lòng nhập ngày hoàn thành.';
    }

    if (empty($data['KetQua'])) {
      $errors['KetQua'] = 'Vui lòng nhập kết quả bảo trì.';
    }

    if (
      $data['ChiPhi'] !== null
      && (!is_numeric($data['ChiPhi']) || (float) $data['ChiPhi'] < 0)
    ) {
      $errors['ChiPhi'] = 'Chi phí phải là số không âm.';
    }

    $errors = array_merge(
      $errors,
      $this->kiemTraNgay(array_merge($baoTri, $data))
    );

    if (!empty($errors)) {
      return redirect()->to(base_url('xu-ly-bao-tri'))
        ->withInput()
        ->with('errors', $errors)
        ->with('showCompleteModal', true);
    }

    $db = \Config\Database::connect();
    $db->transBegin();

    try {
      // Cập nhật phiếu bảo trì
      $updateBaoTri = $this->baoTriModel->builder()
        ->where('MaBaoTri', $maBaoTri)
        ->where('TrangThai', 'dang_xu_ly')
        ->update($data);

      if (!$updateBaoTri || $this->baoTriModel->db->affectedRows() !== 1) {
        throw new \RuntimeException(
          'Không thể cập nhật phiếu bảo trì.'
        );
      }

      // Cập nhật trạng thái thiết bị
      $updateThietBi = $this->thietBiModel->builder()
        ->where('MaTB', $baoTri['MaTB'])
        ->where('TrangThai', 'bao_tri')
        ->update([
          'TrangThai' => $trangThaiThietBi
        ]);

      if (!$updateThietBi || $this->thietBiModel->db->affectedRows() !== 1) {
        throw new \RuntimeException(
          'Không thể cập nhật trạng thái thiết bị.'
        );
      }

      if ($db->transStatus() === false) {
        throw new \RuntimeException('Transaction thất bại.');
      }

      $db->transCommit();

      return redirect()->to(base_url('xu-ly-bao-tri'))
        ->with('success', 'Hoàn thành bảo trì thành công.');
    } catch (\Throwable $e) {
      $db->transRollback();

      log_message(
        'error',
        'Lỗi hoàn thành bảo trì: ' . $e->getMessage()
      );

      return redirect()->to(base_url('xu-ly-bao-tri'))
        ->with('error', 'Hoàn thành bảo trì thất bại. Vui lòng thử lại.');
    }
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
      if (array_key_exists($field, $data) && $data[$field] === '') {
        $data[$field] = null;
      }
    }

    return $data;
  }
  private function getCurrentEmployeeId()
  {
    $maTK = session()->get('MaTK');

    $nhanVien = $this->nhanVienModel
      ->where('MaTK', $maTK)
      ->first();

    return $nhanVien['MaNV'] ?? null;
  }

  private function canManageMaintenance(array $baoTri): bool
  {
    $role = session()->get('Role');

    if ($role === 'admin') {
      return true;
    }

    if ($role === 'employee') {
      $maTK = session()->get('MaTK');

      return $maTK !== null
        && (int) $baoTri['NguoiBaoHong'] === (int) $maTK;
    }

    return false;
  }

  private function getListData(): array
  {
    $query = $this->baoTriModel
      ->select('
            lichsubaotri.*,
            thietbi.MaTaiSan,
            thietbi.TenThietBi,
            nv_bao.HoTen AS TenNguoiBaoHong,
            nv_xu_ly.HoTen AS TenNguoiXuLy
        ')
      ->join('thietbi', 'thietbi.MaTB = lichsubaotri.MaTB')
      ->join('nhanvien AS nv_bao', 'nv_bao.MaTK = lichsubaotri.NguoiBaoHong', 'left')
      ->join('nhanvien AS nv_xu_ly', 'nv_xu_ly.MaNV = lichsubaotri.NguoiXuLy', 'left');

    // Nhân viên chỉ xem phiếu do mình báo hỏng
    if (session()->get('Role') === 'employee') {
      $maTK = session()->get('MaTK');

      if (!$maTK) {
        $baoTri = [];
      } else {
        $baoTri = $query
          ->where('lichsubaotri.NguoiBaoHong', $maTK)
          ->orderBy('lichsubaotri.MaBaoTri', 'DESC')
          ->paginate(10);
      }
    } else {
      // Admin và Super Admin xem toàn bộ
      $baoTri = $query
        ->orderBy('lichsubaotri.MaBaoTri', 'DESC')
        ->paginate(10);
    }

    return [
      'currentPage' => 'bao-tri',
      'baoTri'      => $baoTri,

      'devices' => $this->thietBiModel
        ->select('MaTB, MaTaiSan, TenThietBi, TrangThai')
        ->whereIn('TrangThai', ['co_san', 'hong'])
        ->findAll(),

      'employees' => $this->nhanVienModel
        ->where('Status', 'dang_lam')
        ->findAll(),

      'technicians' => $this->nhanVienModel
        ->where('Status', 'dang_lam')
        ->where('ChucVu', 'Kỹ thuật viên')
        ->findAll(),

      'pager' => $this->baoTriModel->pager,

      'currentMaTK' => session()->get('MaTK'),
      'currentEmployee' => $this->nhanVienModel
        ->where('MaTK', session()->get('MaTK'))
        ->first(),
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
          'nv_bao.MaTK = lichsubaotri.NguoiBaoHong',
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
