<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CapPhatModel;
use App\Models\ChiTietCapPhatModel;
use App\Models\NhanVienModel;
use App\Models\ThietBiModel;
use CodeIgniter\HTTP\ResponseInterface;

class CapPhatController extends BaseController
{
  protected CapPhatModel $capPhatModel;
  protected ChiTietCapPhatModel $chiTietCapPhatModel;

  public function __construct()
  {
    $this->capPhatModel = new CapPhatModel();
    $this->chiTietCapPhatModel = new ChiTietCapPhatModel();
  }
  public function index()
  {
    $nhanVienModel = new NhanVienModel();
    $thietBiModel = new ThietBiModel();
    $filters = [
      'keyword'   => trim($this->request->getGet('keyword') ?? ''),
      'trangThai' => trim($this->request->getGet('trangThai') ?? ''),
    ];
    $data = [
      'currentPage' => 'cap-phat',
      'nhanVien' => $nhanVienModel->where('Status', 'dang_lam')->findAll(),
      'thietBi' => $thietBiModel->where('TrangThai', 'co_san')->findAll(),
    ];

    return view('cap_phat/index', $data);
  }
  public function filter()
  {
    if (!$this->request->isAJAX()) {
      return $this->response->setStatusCode(403)->setJSON([
        'success' => false,
        'message' => 'Yêu cầu không hợp lệ.',
      ]);
    }
    $filters = [
      'keyword'   => trim($this->request->getGet('keyword') ?? ''),
      'trangThai' => trim($this->request->getGet('trangThai') ?? ''),
    ];
    $data = $this->getListData($filters);
    return $this->response->setJSON([
      'success' => true,
      'capPhat' => $data['capPhat'],
      'pager'   => $data['pager']->links('default', 'bootstrap_custom'),
    ]);
  }

  //theem
  public function store()
  {
    if (!$this->request->isAJAX()) {
      return $this->response->setStatusCode(403)
        ->setJSON([
          'success' => false,
          'message' => 'Yêu cầu không hợp lệ',
        ]);
    }

    $maNV = $this->request->getPost('MaNV');
    $maTB = $this->request->getPost('MaTB');
    $tinhTrangCap = trim($this->request->getPost('TinhTrangCap') ?? '');
    $ghiChu = trim($this->request->getPost('GhiChu') ?? '');

    $nguoiCapPhat = session()->get('MaTK');

    $errors = [];

    if (empty($maNV)) {
      $errors['MaNV'] = 'Vui lòng chọn nhân viên nhận.';
    }

    if ($tinhTrangCap === '') {
      $errors['TinhTrangCap'] = 'Vui lòng nhập tình trạng cấp phát.';
    }

    if (!is_array($maTB) || empty($maTB)) {
      $errors['MaTB'] = 'Vui lòng chọn ít nhất một thiết bị.';
    }

    if (empty($nguoiCapPhat)) {
      return $this->response->setStatusCode(401)->setJSON([
        'success' => false,
        'message' => 'Phiên đăng nhập đã hết hạn.',
      ]);
    }

    if (!empty($errors)) {
      return $this->response->setStatusCode(422)->setJSON([
        'success' => false,
        'errors' => $errors,
      ]);
    }
    if (mb_strlen($tinhTrangCap) > 100) {
      $errors['TinhTrangCap'] = 'Tình trạng cấp phát không được vượt quá 100 ký tự.';
    }

    if (mb_strlen($ghiChu) > 1000) {
      $errors['GhiChu'] = 'Ghi chú không được vượt quá 1000 ký tự.';
    }

    if (!empty($errors)) {
      return $this->response->setStatusCode(422)->setJSON([
        'success' => false,
        'errors' => $errors,
      ]);
    }

    $nhanVienModel = new NhanVienModel();
    $nhanVien = $nhanVienModel->find($maNV);
    if (!$nhanVien || $nhanVien['Status'] !== 'dang_lam') {
      return $this->response->setStatusCode(422)->setJSON([
        'success' => false,
        'errors' => [
          'MaNV' => 'Nhân viên không tồn tại hoặc không còn làm việc.',
        ],
      ]);
    }

    $maTB = array_map('intval', $maTB);

    if (in_array(0, $maTB, true) || count($maTB) !== count(array_unique($maTB))) {
      return $this->response->setStatusCode(422)->setJSON([
        'success' => false,
        'errors' => [
          'MaTB' => 'Danh sách thiết bị không hợp lệ.',
        ],
      ]);
    }
    $db = db_connect();

    $thietBi = $db->table('thietbi')
      ->whereIn('MaTB', $maTB)
      ->get()
      ->getResultArray();

    if (count($thietBi) !== count($maTB)) {
      return $this->response->setStatusCode(422)->setJSON([
        'success' => false,
        'errors' => [
          'MaTB' => 'Có thiết bị không tồn tại trong hệ thống.',
        ],
      ]);
    }
    foreach ($thietBi as $tb) {
      if ($tb['TrangThai'] !== 'co_san') {
        return $this->response->setStatusCode(422)->setJSON([
          'success' => false,
          'errors' => [
            'MaTB' => 'Có thiết bị không còn ở trạng thái có sẵn. Vui lòng tải lại danh sách.',
          ],
        ]);
      }
    }
    $db->transBegin();
    try {
      $db->table('thietbi')
        ->whereIn('MaTB', $maTB)
        ->where('TrangThai', 'co_san')
        ->update([
          'TrangThai' => 'cho_ban_giao',
        ]);

      if ($db->affectedRows() !== count($maTB)) {
        $db->transRollback();

        return $this->response
          ->setStatusCode(409)
          ->setJSON([
            'success' => false,
            'message' => 'Trạng thái thiết bị đã thay đổi. Vui lòng tải lại danh sách.',
          ]);
      }
      $phieuData = [
        'MaNV'          => $maNV,
        'NguoiCapPhat'  => $nguoiCapPhat,
        'NgayCapPhat'   => null,
        'TrangThai'     => 'cho_ban_giao',
        'GhiChu'        => $ghiChu ?: null,
      ];

      if (!$this->capPhatModel->insert($phieuData)) {
        $errors = $this->capPhatModel->errors();

        $db->transRollback();

        return $this->response
          ->setStatusCode(422)
          ->setJSON([
            'success' => false,
            'message' => 'Không thể tạo phiếu cấp phát.',
            'errors'  => $errors,
          ]);
      }
      $maPhieu = $this->capPhatModel->getInsertID();

      // tao chi tiet cap phat
      foreach ($maTB as $idTB) {
        $chiTietData = [
          'MaPhieu'      => $maPhieu,
          'MaTB'         => $idTB,
          'TinhTrangCap' => $tinhTrangCap,
          'TrangThai'    => 'cho_ban_giao',
        ];

        if (!$this->chiTietCapPhatModel->insert($chiTietData)) {
          $errors = $this->chiTietCapPhatModel->errors();

          $db->transRollback();

          return $this->response
            ->setStatusCode(422)
            ->setJSON([
              'success' => false,
              'message' => 'Không thể tạo chi tiết cấp phát.',
              'errors'  => $errors,
            ]);
        }
      }
      if ($db->transStatus() === false) {
        $db->transRollback();

        return $this->response
          ->setStatusCode(500)
          ->setJSON([
            'success' => false,
            'message' => 'Có lỗi xảy ra khi lưu dữ liệu.',
          ]);
      }

      $db->transCommit();

      return $this->response->setJSON([
        'success' => true,
        'message' => 'Tạo phiếu cấp phát thành công.',
        'maPhieu' => $maPhieu,
      ]);
    } catch (\Throwable $e) {
      $db->transRollback();

      return $this->response
        ->setStatusCode(500)
        ->setJSON([
          'success' => false,
          'message' => 'Đã xảy ra lỗi hệ thống khi tạo phiếu cấp phát.',
        ]);
    }
  }
  // xem
  public function detail($id)
  {
    if (!$this->request->isAJAX()) {
      return $this->response->setStatusCode(403)->setJSON([
        'success' => false,
        'message' => 'Yêu cầu không hợp lệ.',
      ]);
    }

    $db = db_connect();
    $phieuCap = $db->table('phieucapphat p')
      ->select(['p.*', 'nv.HoTen', 'u.UserName AS TenNguoiCapPhat',])
      ->join('nhanvien nv', 'nv.MaNV = p.MaNV')
      ->join('users u', 'u.MaTK = p.NguoiCapPhat')
      ->where('p.MaPhieu', $id)
      ->get()
      ->getRowArray();

    if (!$phieuCap) {
      return $this->response->setStatusCode(404)->setJSON([
        'success' => false,
        'message' => 'Phiếu cấp phát không tồn tại.',
      ]);
    }
    $chiTietPhieu = $db->table('chitietcapphat ct')
      ->select(['ct.*', 'tb.MaTaiSan', 'tb.TenThietBi', 'tb.ThuongHieu', 'tb.Model', 'tb.SoSerial',])
      ->join('thietbi tb', 'tb.MaTB = ct.MaTB')
      ->where('ct.MaPhieu', $id)
      ->orderBy('ct.MaChiTiet', 'ASC')
      ->get()
      ->getResultArray();

    return $this->response->setJSON([
      'success' => true,
      'phieu' => $phieuCap,
      'chiTiet' => $chiTietPhieu,
    ]);
  }
  // sửa
  public function edit($id)
  {
    if (!$this->request->isAJAX()) {
      return $this->response->setStatusCode(403)->setJSON([
        'success' => false,
        'message' => 'Yêu cầu không hợp lệ.',
      ]);
    }

    $db = db_connect();

    $phieuCap = $db->table('phieucapphat p')
      ->select([
        'p.*',
        'nv.HoTen',
      ])
      ->join('nhanvien nv', 'nv.MaNV = p.MaNV')
      ->where('p.MaPhieu', $id)
      ->get()
      ->getRowArray();

    if (!$phieuCap) {
      return $this->response->setStatusCode(404)->setJSON([
        'success' => false,
        'message' => 'Phiếu cấp phát không tồn tại.',
      ]);
    }

    if ($phieuCap['TrangThai'] !== 'cho_ban_giao') {
      return $this->response->setStatusCode(409)->setJSON([
        'success' => false,
        'message' => 'Chỉ được chỉnh sửa phiếu đang chờ bàn giao.',
      ]);
    }

    $thietBi = $db->table('thietbi tb')
      ->select([
        'tb.MaTB',
        'tb.MaTaiSan',
        'tb.TenThietBi',
        'tb.ThuongHieu',
        'ct.TinhTrangCap',
        'CASE WHEN ct.MaChiTiet IS NOT NULL THEN 1 ELSE 0 END AS DaChon',
      ], false)
      ->join(
        'chitietcapphat ct',
        "ct.MaTB = tb.MaTB
            AND ct.MaPhieu = " . (int) $id . "
            AND ct.TrangThai = 'cho_ban_giao'",
        'left'
      )
      ->groupStart()
      ->where('tb.TrangThai', 'co_san')
      ->orWhere('ct.MaChiTiet IS NOT NULL', null, false)
      ->groupEnd()
      ->orderBy('tb.MaTB', 'ASC')
      ->get()
      ->getResultArray();

    $tinhTrangCap = '';

    foreach ($thietBi as $tb) {
      if ((int) $tb['DaChon'] === 1) {
        $tinhTrangCap = $tb['TinhTrangCap'] ?? '';
        break;
      }
    }

    return $this->response->setJSON([
      'success' => true,
      'phieu' => $phieuCap,
      'thietBi' => $thietBi,
      'tinhTrangCap' => $tinhTrangCap,
    ]);
  }
  public function update($id)
  {
    if (!$this->request->isAJAX()) {
      return $this->response->setStatusCode(403)->setJSON([
        'success' => false,
        'message' => 'Yêu cầu không hợp lệ.',
      ]);
    }

    $db = db_connect();

    $maNV = trim((string) $this->request->getPost('MaNV'));
    $tinhTrangCap = trim((string) $this->request->getPost('TinhTrangCap'));
    $ghiChu = trim((string) $this->request->getPost('GhiChu'));

    $maTB = $this->request->getPost('MaTB') ?? [];
    $danhSachMaTB = [];

    foreach ($maTB as $ma) {
      $ma = (int) $ma;

      if ($ma > 0 && !in_array($ma, $danhSachMaTB)) {
        $danhSachMaTB[] = $ma;
      }
    }

    $maTB = $danhSachMaTB;

    $errors = [];
    if ($maNV === '') {
      $errors['MaNV'] = 'Vui lòng chọn nhân viên nhận.';
    }

    if ($tinhTrangCap === '') {
      $errors['TinhTrangCap'] = 'Vui lòng nhập tình trạng cấp phát.';
    } elseif (mb_strlen($tinhTrangCap) > 100) {
      $errors['TinhTrangCap'] = 'Tình trạng cấp phát không được vượt quá 100 ký tự.';
    }

    if (count($maTB) === 0) {
      $errors['MaTB'] = 'Vui lòng chọn ít nhất một thiết bị.';
    }

    if (mb_strlen($ghiChu) > 1000) {
      $errors['GhiChu'] = 'Ghi chú không được vượt quá 1000 ký tự.';
    }

    if (!empty($errors)) {
      return $this->response->setStatusCode(422)->setJSON([
        'success' => false,
        'message' => 'Dữ liệu không hợp lệ.',
        'errors' => $errors,
      ]);
    }

    $phieuCap = $db->table('phieucapphat')
      ->where('MaPhieu', $id)
      ->get()
      ->getRowArray();

    if (!$phieuCap) {
      return $this->response->setStatusCode(404)->setJSON([
        'success' => false,
        'message' => 'Phiếu cấp phát không tồn tại.',
      ]);
    }

    if ($phieuCap['TrangThai'] !== 'cho_ban_giao') {
      return $this->response->setStatusCode(409)->setJSON([
        'success' => false,
        'message' => 'Chỉ được chỉnh sửa phiếu đang chờ bàn giao.',
      ]);
    }

    $nhanVien = $db->table('nhanvien')
      ->where('MaNV', $maNV)
      ->where('Status', 'dang_lam')
      ->get()
      ->getRowArray();

    if (!$nhanVien) {
      return $this->response->setStatusCode(422)->setJSON([
        'success' => false,
        'message' => 'Nhân viên không tồn tại hoặc đã ngừng làm việc.',
        'errors' => [
          'MaNV' => 'Vui lòng chọn nhân viên đang làm việc.',
        ],
      ]);
    }
    $chiTietHienTai = $db->table('chitietcapphat')
      ->select('MaTB')
      ->where('MaPhieu', $id)
      ->where('TrangThai', 'cho_ban_giao')
      ->get()
      ->getResultArray();

    $maTBHienTai = array_map('intval', array_column($chiTietHienTai, 'MaTB'));

    $maTBGiuLai = array_values(array_intersect($maTB, $maTBHienTai));
    $maTBThemMoi = array_values(array_diff($maTB, $maTBHienTai));
    $maTBXoa = array_values(array_diff($maTBHienTai, $maTB));

    // kiem tra tbi them mới có sẵn hay k
    if (!empty($maTBThemMoi)) {
      $thietBiKhaDung = $db->table('thietbi')
        ->select('MaTB')
        ->whereIn('MaTB', $maTBThemMoi)
        ->where('TrangThai', 'co_san')
        ->get()
        ->getResultArray();

      $maTBKhaDung = array_map('intval', array_column($thietBiKhaDung, 'MaTB'));

      if (count($maTBKhaDung) !== count($maTBThemMoi)) {
        return $this->response->setStatusCode(409)->setJSON([
          'success' => false,
          'message' => 'Một hoặc nhiều thiết bị mới chọn không còn khả dụng.',
          'errors' => [
            'MaTB' => 'Vui lòng tải lại danh sách thiết bị.',
          ],
        ]);
      }
    }
    $db->transBegin();
    try {
      $db->table('phieucapphat')
        ->where('MaPhieu', $id)
        ->update([
          'MaNV' => $maNV,
          'GhiChu' => $ghiChu !== '' ? $ghiChu : null,
        ]);

      $db->table('chitietcapphat')
        ->where('MaPhieu', $id)
        ->where('TrangThai', 'cho_ban_giao')
        ->update([
          'TinhTrangCap' => $tinhTrangCap,
        ]);

      if (!empty($maTBXoa)) {
        $db->table('thietbi')
          ->whereIn('MaTB', $maTBXoa)
          ->update(['TrangThai' => 'co_san']);

        $db->table('chitietcapphat')
          ->where('MaPhieu', $id)
          ->whereIn('MaTB', $maTBXoa)
          ->where('TrangThai', 'cho_ban_giao')
          ->delete();
      }
      if (!empty($maTBThemMoi)) {
        $dataChiTiet = [];
        foreach ($maTBThemMoi as $maThietBi) {
          $dataChiTiet[] = [
            'MaPhieu' => $id,
            'MaTB' => $maThietBi,
            'TinhTrangCap' => $tinhTrangCap,
            'TrangThai' => 'cho_ban_giao',
          ];
        }
        $db->table('chitietcapphat')->insertBatch($dataChiTiet);

        $db->table('thietbi')
          ->whereIn('MaTB', $maTBThemMoi)
          ->update(['TrangThai' => 'cho_ban_giao']);
      }
      if ($db->transStatus() === false) {
        $db->transRollback();

        return $this->response->setStatusCode(500)->setJSON([
          'success' => false,
          'message' => 'Không thể cập nhật phiếu cấp phát.',
        ]);
      }
      $db->transCommit();

      return $this->response->setJSON([
        'success' => true,
        'message' => 'Cập nhật phiếu cấp phát thành công.',
      ]);
    } catch (\Throwable $e) {
      $db->transRollback();

      return $this->response->setStatusCode(500)->setJSON([
        'success' => false,
        'message' => 'Đã xảy ra lỗi khi cập nhật phiếu cấp phát.',
      ]);
    }
  }
  // bàn giao
  function banGiao($id)
  {
    if (!$this->request->isAJAX()) {
      return $this->response->setStatusCode(403)
        ->setJSON([
          'success' => false,
          'message' => 'Yêu cầu không hợp lệ',
        ]);
    }
    $db = db_connect();
    $phieu = $this->capPhatModel->find($id);
    if (!$phieu) {
      return $this->response->setStatusCode(404)
        ->setJSON([
          'success' => false,
          'message' => 'Không tìm thấy phiếu cấp phát.',
        ]);
    }

    if ($phieu['TrangThai'] !== 'cho_ban_giao') {
      return $this->response->setStatusCode(409)
        ->setJSON([
          'success' => false,
          'message' => 'Phiếu không ở trạng thái chờ bàn giao.',
        ]);
    }
    $chiTiet = $db->table('chitietcapphat')
      ->where('MaPhieu', $id)
      ->where('TrangThai', 'cho_ban_giao')
      ->get()
      ->getResultArray();

    if (empty($chiTiet)) {
      return $this->response->setStatusCode(409)
        ->setJSON([
          'success' => false,
          'message' => 'Phiếu không có thiết bị chờ bàn giao.',
        ]);
    }

    $maTB = array_column($chiTiet, 'MaTB');
    $db->transBegin();
    try {
      $db->table('thietbi')
        ->whereIn('MaTB', $maTB)
        ->where('TrangThai', 'cho_ban_giao')
        ->update([
          'TrangThai' => 'dang_su_dung'
        ]);
      if ($db->affectedRows() !== count($maTB)) {
        $db->transRollback();
        return $this->response->setStatusCode(409)
          ->setJSON([
            'success' => false,
            'message' => 'Trạng thái thiết bị đã thay đổi. Vui lòng tải lại dữ liệu.',
          ]);
      }

      $db->table('chitietcapphat')
        ->where('MaPhieu', $id)
        ->whereIn('MaTB', $maTB)
        ->where('TrangThai', 'cho_ban_giao')
        ->update([
          'TrangThai' => 'dang_su_dung'
        ]);
      if ($db->affectedRows() !== count($maTB)) {
        $db->transRollback();
        return $this->response->setStatusCode(409)
          ->setJSON([
            'success' => false,
            'message' => 'Không thể cập nhật chi tiết bàn giao.',
          ]);
      }
      $db->table('phieucapphat')
        ->where('MaPhieu', $id)
        ->where('TrangThai', 'cho_ban_giao')
        ->update([
          'TrangThai' => 'dang_su_dung',
          'NgayCapPhat' => date('Y-m-d H:i:s')
        ]);

      if ($db->affectedRows() !== 1) {
        $db->transRollback();

        return $this->response->setStatusCode(409)
          ->setJSON([
            'success' => false,
            'message' => 'Không thể cập nhật phiếu cấp phát.',
          ]);
      }
      if ($db->transStatus() === false) {
        $db->transRollback();

        return $this->response->setStatusCode(500)
          ->setJSON([
            'success' => false,
            'message' => 'Có lỗi xảy ra khi lưu dữ liệu.',
          ]);
      }

      $db->transCommit();

      return $this->response->setJSON([
        'success' => true,
        'message' => 'Xác nhận bàn giao thiết bị thành công.',
        'maPhieu' => $id,
      ]);
    } catch (\Throwable $e) {
      $db->transRollback();
      return $this->response->setStatusCode(500)
        ->setJSON([
          'success' => false,
          'message' => 'Đã xảy ra lỗi hệ thống khi xác nhận bàn giao.',
        ]);
    }
  }
  //hủy phiếu (chỉ chờ bàn giao)
  public function huy($id)
  {
    if (!$this->request->isAJAX()) {
      return $this->response->setStatusCode(403)->setJSON([
        'success' => false,
        'message' => 'Yêu cầu không hợp lệ.',
      ]);
    }

    $db = db_connect();

    $phieu = $this->capPhatModel->find($id);

    if (!$phieu) {
      return $this->response->setStatusCode(404)->setJSON([
        'success' => false,
        'message' => 'Không tìm thấy phiếu cấp phát.',
      ]);
    }

    if ($phieu['TrangThai'] !== 'cho_ban_giao') {
      return $this->response->setStatusCode(409)->setJSON([
        'success' => false,
        'message' => 'Chỉ được hủy phiếu đang chờ bàn giao.',
      ]);
    }

    $chiTiet = $db->table('chitietcapphat')
      ->select('MaTB')
      ->where('MaPhieu', $id)
      ->where('TrangThai', 'cho_ban_giao')
      ->get()
      ->getResultArray();

    if (empty($chiTiet)) {
      return $this->response->setStatusCode(409)->setJSON([
        'success' => false,
        'message' => 'Phiếu không có thiết bị chờ bàn giao.',
      ]);
    }

    $maTB = array_map('intval', array_column($chiTiet, 'MaTB'));

    $db->transBegin();

    try {
      $db->table('thietbi')
        ->whereIn('MaTB', $maTB)
        ->where('TrangThai', 'cho_ban_giao')
        ->update([
          'TrangThai' => 'co_san',
        ]);

      if ($db->affectedRows() !== count($maTB)) {
        throw new \RuntimeException(
          'Trạng thái thiết bị đã thay đổi. Vui lòng tải lại dữ liệu.'
        );
      }

      $db->table('chitietcapphat')
        ->where('MaPhieu', $id)
        ->where('TrangThai', 'cho_ban_giao')
        ->update([
          'TrangThai' => 'da_huy',
        ]);

      if ($db->affectedRows() !== count($maTB)) {
        throw new \RuntimeException(
          'Không thể cập nhật chi tiết phiếu.'
        );
      }

      $db->table('phieucapphat')
        ->where('MaPhieu', $id)
        ->where('TrangThai', 'cho_ban_giao')
        ->update([
          'TrangThai' => 'da_huy',
        ]);

      if ($db->affectedRows() !== 1) {
        throw new \RuntimeException(
          'Không thể cập nhật trạng thái phiếu.'
        );
      }

      if ($db->transStatus() === false) {
        throw new \RuntimeException('Giao dịch thất bại.');
      }

      $db->transCommit();

      return $this->response->setJSON([
        'success' => true,
        'message' => 'Hủy phiếu cấp phát thành công.',
      ]);
    } catch (\Throwable $e) {
      $db->transRollback();

      log_message('error', 'Hủy phiếu cấp phát: ' . $e->getMessage());

      return $this->response->setStatusCode(500)->setJSON([
        'success' => false,
        'message' => $e->getMessage(),
      ]);
    }
  }
  // THU HỒI 
  public function getDataThuHoi($id)
  {
    if (!$this->request->isAJAX()) {
      return $this->response->setStatusCode(403)->setJSON([
        'success' => false,
        'message' => 'Yêu cầu không hợp lệ.',
      ]);
    }

    $db = db_connect();

    $phieu = $db->table('phieucapphat p')
      ->select([
        'p.MaPhieu',
        'p.MaNV',
        'p.TrangThai',
        'nv.HoTen',
      ])
      ->join('nhanvien nv', 'nv.MaNV = p.MaNV')
      ->where('p.MaPhieu', $id)
      ->get()
      ->getRowArray();

    if (!$phieu) {
      return $this->response->setStatusCode(404)->setJSON([
        'success' => false,
        'message' => 'Không tìm thấy phiếu cấp phát.',
      ]);
    }

    if (!in_array($phieu['TrangThai'], [
      'dang_su_dung',
      'thu_hoi_mot_phan'
    ], true)) {
      return $this->response->setStatusCode(409)->setJSON([
        'success' => false,
        'message' => 'Phiếu không có thiết bị đủ điều kiện thu hồi.',
      ]);
    }

    $chiTiet = $db->table('chitietcapphat ct')
      ->select([
        'ct.MaChiTiet',
        'ct.MaPhieu',
        'ct.MaTB',
        'ct.TinhTrangCap',
        'ct.TrangThai',
        'tb.MaTaiSan',
        'tb.TenThietBi',
        'tb.ThuongHieu',
        'tb.Model',
        'tb.SoSerial',
      ])
      ->join('thietbi tb', 'tb.MaTB = ct.MaTB')
      ->where('ct.MaPhieu', $id)
      ->where('ct.TrangThai', 'dang_su_dung')
      ->orderBy('ct.MaChiTiet', 'ASC')
      ->get()
      ->getResultArray();

    if (empty($chiTiet)) {
      return $this->response->setStatusCode(409)->setJSON([
        'success' => false,
        'message' => 'Phiếu không còn thiết bị đang sử dụng để thu hồi.',
      ]);
    }

    return $this->response->setJSON([
      'success' => true,
      'message' => 'Lấy dữ liệu thu hồi thành công.',
      'phieu' => $phieu,
      'chiTiet' => $chiTiet,
    ]);
  }

  function thuHoi($id)
  {
    if (!$this->request->isAJAX()) {
      return $this->response->setStatusCode(403)->setJSON([
        'success' => false,
        'message' => 'Yêu cầu không hợp lệ.',
      ]);
    }

    $db = db_connect();
    $nguoiThuHoi = session()->get('MaTK');

    if (empty($nguoiThuHoi)) {
      return $this->response->setStatusCode(401)->setJSON([
        'success' => false,
        'message' => 'Phiên đăng nhập đã hết hạn.',
      ]);
    }

    $danhSachThuHoi = $this->request->getPost('danhSachThuHoi');
    if (!is_array($danhSachThuHoi) || empty($danhSachThuHoi)) {
      return $this->response->setStatusCode(422)->setJSON([
        'success' => false,
        'message' => 'Vui lòng chọn ít nhất một thiết bị cần thu hồi.',
      ]);
    }
    $phieu = $this->capPhatModel->find($id);

    if (!$phieu) {
      return $this->response->setStatusCode(404)->setJSON([
        'success' => false,
        'message' => 'Không tìm thấy phiếu cấp phát.',
      ]);
    }
    if (!in_array($phieu['TrangThai'], ['dang_su_dung', 'thu_hoi_mot_phan'], true)) {
      return $this->response->setStatusCode(409)->setJSON([
        'success' => false,
        'message' => 'Phiếu không ở trạng thái cho phép thu hồi.',
      ]);
    }
    $danhSachHopLe = [];
    $maChiTietDaChon = [];

    foreach ($danhSachThuHoi as $item) {

      if (!is_array($item)) {
        return $this->response->setStatusCode(422)->setJSON([
          'success' => false,
          'message' => 'Dữ liệu thiết bị không hợp lệ.',
        ]);
      }

      $maChiTiet = (int) ($item['MaChiTiet'] ?? 0);

      $trangThai = trim((string) ($item['TrangThaiThuHoi'] ?? ''));

      $tinhTrang = trim((string) ($item['TinhTrangThuHoi'] ?? ''));

      $ghiChu = trim((string) ($item['GhiChuThuHoi'] ?? ''));

      if ($maChiTiet <= 0 || in_array($maChiTiet, $maChiTietDaChon, true)) {
        return $this->response->setStatusCode(422)->setJSON([
          'success' => false,
          'message' => 'Danh sách thiết bị không hợp lệ hoặc bị trùng.',
        ]);
      }

      if (!in_array($trangThai, ['da_thu_hoi', 'mat'], true)) {
        return $this->response->setStatusCode(422)->setJSON([
          'success' => false,
          'message' => 'Kết quả thu hồi không hợp lệ.',
        ]);
      }

      if ($tinhTrang === '' || mb_strlen($tinhTrang) > 100) {
        return $this->response->setStatusCode(422)->setJSON([
          'success' => false,
          'message' => 'Tình trạng thu hồi phải từ 1 đến 100 ký tự.',
        ]);
      }

      if (mb_strlen($ghiChu) > 1000) {
        return $this->response->setStatusCode(422)->setJSON([
          'success' => false,
          'message' => 'Ghi chú không được vượt quá 1000 ký tự.',
        ]);
      }

      $maChiTietDaChon[] = $maChiTiet;

      $danhSachHopLe[] = [
        'MaChiTiet' => $maChiTiet,
        'TrangThaiThuHoi' => $trangThai,
        'TinhTrangThuHoi' => $tinhTrang,
        'GhiChuThuHoi' => $ghiChu,
      ];
    }
    $db->transBegin();
    try {
      foreach ($danhSachHopLe as $item) {
        $maChiTiet = $item['MaChiTiet'];
        $chiTiet = $db->table('chitietcapphat')
          ->where('MaChiTiet', $maChiTiet)
          ->where('MaPhieu', $id)
          ->where('TrangThai', 'dang_su_dung')
          ->get()
          ->getRowArray();

        if (!$chiTiet) {
          throw new \RuntimeException(
            'Có thiết bị không thuộc phiếu hoặc không còn ở trạng thái đang sử dụng.'
          );
        }

        $trangThaiThietBi = $item['TrangThaiThuHoi'] === 'mat' ? 'mat' : 'co_san';
        $db->table('chitietcapphat')
          ->where('MaChiTiet', $maChiTiet)
          ->where('MaPhieu', $id)
          ->where('TrangThai', 'dang_su_dung')
          ->update([
            'NgayThuHoi' => date('Y-m-d H:i:s'),
            'NguoiThuHoi' => $nguoiThuHoi,
            'TinhTrangThuHoi' => $item['TinhTrangThuHoi'],
            'GhiChuThuHoi' => $item['GhiChuThuHoi'] !== '' ? $item['GhiChuThuHoi'] : null,
            'TrangThai' => $item['TrangThaiThuHoi'],
          ]);
        if ($db->affectedRows() !== 1) {
          throw new \RuntimeException(
            'Không thể cập nhật thông tin thu hồi thiết bị.'
          );
        }

        $db->table('thietbi')
          ->where('MaTB', $chiTiet['MaTB'])
          ->where('TrangThai', 'dang_su_dung')
          ->update([
            'TrangThai' => $trangThaiThietBi,
          ]);

        if ($db->affectedRows() !== 1) {
          throw new \RuntimeException(
            'Không thể cập nhật trạng thái thiết bị.'
          );
        }

        $soLuongConLai = $db->table('chitietcapphat')
          ->where('MaPhieu', $id)
          ->where('TrangThai', 'dang_su_dung')
          ->countAllResults();


        $trangThaiPhieu = $soLuongConLai > 0
          ? 'thu_hoi_mot_phan'
          : 'da_thu_hoi';


        $db->table('phieucapphat')
          ->where('MaPhieu', $id)
          ->whereIn('TrangThai', ['dang_su_dung', 'thu_hoi_mot_phan'])
          ->update([
            'TrangThai' => $trangThaiPhieu
          ]);

        if ($db->affectedRows() !== 1) {
          throw new \RuntimeException(
            'Không thể cập nhật trạng thái phiếu cấp phát.'
          );
        }

        if ($db->transStatus() === false) {
          throw new \RuntimeException('Giao dịch thu hồi thất bại.');
        }

        $db->transCommit();

        return $this->response->setJSON([
          'success' => true,
          'message' => 'Xử lý thu hồi thiết bị thành công.',
          'trangThaiPhieu' => $trangThaiPhieu,
          'soLuongDaXuLy' => count($danhSachHopLe),
          'soLuongConLai' => $soLuongConLai
        ]);
      }
    } catch (\Throwable $e) {
      $db->transRollback();
      return $this->response->setStatusCode(500)->setJSON([
        'success' => false,
        'message' => $e->getMessage(),
      ]);
    }
  }
  // xuất excel
  public function exportExcel()
  {
    if (!$this->request->isAJAX()) {
      return $this->response->setStatusCode(403)->setJSON([
        'success' => false,
        'message' => 'Yêu cầu không hợp lệ.',
      ]);
    }

    $filters = [
      'keyword' => trim($this->request->getGet('keyword') ?? ''),
      'trangThai' => trim($this->request->getGet('trangThai') ?? ''),
    ];

    $data = $this->getListData($filters, false);

    return $this->response->setJSON([
      'success' => true,
      'capPhat' => $data['capPhat'],
    ]);
  }
  // hàm dùng chung
  public function getListData(array $filters = [], bool $paginate = true): array
  {
    $defaultFilters = [
      'keyword'   => '',
      'trangThai' => '',
    ];

    $filters = array_merge($defaultFilters, $filters);
    $statusList = [
      'cho_ban_giao',
      'dang_su_dung',
      'thu_hoi_mot_phan',
      'da_thu_hoi',
      'da_huy',
    ];

    $builder = $this->capPhatModel
      ->select([
        'phieucapphat.*',
        'nhanvien.HoTen',
        'users.UserName AS TenNguoiCapPhat',
        'COUNT(chitietcapphat.MaChiTiet) AS SoLuongThietBi',
      ])
      ->join(
        'nhanvien',
        'nhanvien.MaNV = phieucapphat.MaNV'
      )
      ->join(
        'users',
        'users.MaTK = phieucapphat.NguoiCapPhat'
      )
      ->join(
        'chitietcapphat',
        'chitietcapphat.MaPhieu = phieucapphat.MaPhieu',
        'left'
      )
      ->groupBy('phieucapphat.MaPhieu');

    // Tìm kiếm
    if ($filters['keyword'] !== '') {
      $builder->groupStart()
        ->like('phieucapphat.MaPhieu', $filters['keyword'])
        ->orLike('nhanvien.HoTen', $filters['keyword'])
        ->orLike('users.UserName', $filters['keyword'])
        ->groupEnd();
    }

    // Lọc trạng thái
    if (in_array($filters['trangThai'], $statusList, true)) {
      $builder->where(
        'phieucapphat.TrangThai',
        $filters['trangThai']
      );
    }
    $builder->orderBy('phieucapphat.MaPhieu', 'DESC');

    $capPhat = $paginate ? $builder->paginate(10) : $builder->findAll();

    return [
      'currentPage' => 'cap-phat',
      'capPhat' => $capPhat,
      'pager' => $paginate ? $this->capPhatModel->pager : null,
      'filters' => $filters,
    ];
  }
}
