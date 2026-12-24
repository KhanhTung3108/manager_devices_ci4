<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\NhanVienModel;
use App\Models\UserModel;
use CodeIgniter\HTTP\ResponseInterface;

class TaiKhoanController extends BaseController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    // Danh sách tài khoản
    public function index()
    {
        $data = $this->getListData();

        $editId = session()->getFlashdata('editId');

        if ($editId && $this->isValidId($editId)) {
            $taiKhoan = $this->userModel->find($editId);

            if ($taiKhoan && (int) $taiKhoan['IsSuperAdmin'] !== 1) {
                $data['taiKhoanEdit'] = $taiKhoan;
            }
        }

        return view('tai_khoan/index', $data);
    }

    // Chi tiết tài khoản
    public function detail($id)
    {
        if (!$this->isValidId($id)) {
            return redirect()->to(base_url('tai-khoan'))
                ->with('error', 'Mã tài khoản không hợp lệ.');
        }

        $taiKhoan = $this->userModel
            ->select('users.MaTK, users.UserName, users.Role, users.Status, users.IsSuperAdmin, nhanvien.MaNhanSu, nhanvien.HoTen, nhanvien.Email, nhanvien.SDT, nhanvien.ChucVu')
            ->join('nhanvien', 'nhanvien.MaTK = users.MaTK', 'left')
            ->where('users.MaTK', $id)
            ->first();

        if (!$taiKhoan) {
            return redirect()->to(base_url('tai-khoan'))
                ->with('error', 'Không tìm thấy tài khoản.');
        }
        $data = $this->getListData();
        $data['taiKhoanDetail'] = $taiKhoan;

        return view('tai_khoan/index', $data);
    }

    // Hiển thị form sửa tài khoản
    public function edit()
    {
        $id = $this->request->getPost('MaTK');

        if (!$this->isValidId($id)) {
            return redirect()->to(base_url('tai-khoan'))
                ->with('error', 'Mã tài khoản không hợp lệ.');
        }

        $taiKhoan = $this->userModel->find($id);

        if (!$taiKhoan) {
            return redirect()->to(base_url('tai-khoan'))
                ->with('error', 'Không tìm thấy tài khoản.');
        }
        if (!$this->canEditAccount($taiKhoan)) {
            return redirect()->to(base_url('tai-khoan'))
                ->with('error', 'Bạn không có quyền chỉnh sửa tài khoản này.');
        }

        $data = $this->getListData();
        $data['taiKhoanEdit'] = $taiKhoan;

        return view('tai_khoan/index', $data);
    }

    // Cập nhật tài khoản
    public function update($id)
    {
        if (!$this->isValidId($id)) {
            return redirect()->to(base_url('tai-khoan'))
                ->with('error', 'Mã tài khoản không hợp lệ.');
        }

        $taiKhoan = $this->userModel->find($id);

        if (!$taiKhoan) {
            return redirect()->to(base_url('tai-khoan'))
                ->with('error', 'Không tìm thấy tài khoản.');
        }
        if (!$this->canEditAccount($taiKhoan)) {
            return redirect()->to(base_url('tai-khoan'))
                ->with('error', 'Bạn không có quyền chỉnh sửa tài khoản này.');
        }
        $status = $this->request->getPost('Status');
        if ($this->isSuperAdmin()) {
            $updateData = [
                'Role'   => $this->request->getPost('Role'),
                'Status' => $status,
            ];
        } else {
            // Admin chỉ được thay đổi trạng thái Employee
            // Role luôn lấy từ dữ liệu hiện tại trong database
            $updateData = [
                'Role'   => $taiKhoan['Role'],
                'Status' => $status,
            ];
        }

        $this->userModel->setRulesForUpdate();

        if (!$this->userModel->validate($updateData)) {
            return redirect()->to(base_url('tai-khoan'))
                ->with('errors', $this->userModel->errors())
                ->with('editId', $id);
        }

        if (!$this->userModel->update($id, $updateData)) {
            return redirect()->to(base_url('tai-khoan'))
                ->with('errors', $this->userModel->errors())
                ->with('editId', $id);
        }

        return redirect()->to(base_url('tai-khoan'))
            ->with('success', 'Cập nhật tài khoản thành công.');
    }
    //hàm dùng chung
    // Kiểm tra mã tài khoản
    private function isValidId($id): bool
    {
        return ctype_digit((string) $id) && (int) $id > 0;
    }

    // Lấy dữ liệu danh sách tài khoản
    private function getListData(): array
    {
        return [
            'currentPage' => 'tai-khoan',
            'taiKhoan' => $this->userModel
                ->select('users.MaTK, users.UserName, users.Role, users.Status, users.IsSuperAdmin, nhanvien.MaNhanSu, nhanvien.HoTen')
                ->join('nhanvien', 'nhanvien.MaTK = users.MaTK', 'left')
                ->orderBy('users.MaTK', 'DESC')
                ->paginate(10),
            'pager' => $this->userModel->pager,
        ];
    }
    // Kiểm tra tài khoản hiện tại có phải Super Admin không
    private function isSuperAdmin(): bool
    {
        return (int) session()->get('IsSuperAdmin') === 1;
    }
    // Kiểm tra quyền chỉnh sửa 
    private function canEditAccount(array $taiKhoan): bool
    {
        $currentId = (int) session()->get('MaTK');
        $targetId  = (int) $taiKhoan['MaTK'];

        // Không cho phép chỉnh sửa bất kỳ tài khoản Super Admin nào
        if ((int) $taiKhoan['IsSuperAdmin'] === 1) {
            return false;
        }

        // Không cho phép tự chỉnh sửa tài khoản
        if ($currentId === $targetId) {
            return false;
        }

        // Super Admin được sửa Admin và Employee
        if ($this->isSuperAdmin()) {
            return true;
        }

        // Admin chỉ được sửa trạng thái Employee
        return ($taiKhoan['Role'] === 'employee');
    }
}
