<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\NhanVienModel;
use CodeIgniter\HTTP\ResponseInterface;

class NhanVienController extends BaseController
{
    protected $nhanVienModel;
    public function __construct()
    {
        $this->nhanVienModel = new NhanVienModel();
    }
    public function index()
    {
        $data = $this->getListData();
        $data['showCreateModal'] =  session()->getFlashdata('showCreateModal') ?? false;
        $data['employeesEdit'] = session()->getFlashdata('employeesEdit');
        $data['showEditModal'] = session()->getFlashdata('showEditModal') ?? false;
        return view('nhan_vien/index', $data);
    }
    public function store()
    {
        $data = $this->request->getPost() ?? [];
        foreach ($data as $key => $value) {
            if (is_string($value)) {
                $data[$key] = trim($value);
            }
        }
        $data['Status'] = 'dang_lam';
        if (($data['ChucVu'] ?? '') === '') {
            $data['ChucVu'] = null;
        }
        unset($data['MaNV']);
        $this->nhanVienModel->setRulesForInsert();

        $db = \Config\Database::connect();
        $userExist = $db->table('users')
            ->where('UserName', $data['Email'])
            ->countAllResults();

        if ($userExist > 0) {
            return redirect()->to(base_url('nhan-vien'))
                ->withInput()
                ->with('errors', ['Email' => 'Email này đã tồn tại.'])
                ->with('showCreateModal', true);
        }
        $db->transBegin();
        try {
            $userData = [
                'UserName' => $data['Email'],
                'PassWord' => password_hash(strtolower($data['MaNhanSu']), PASSWORD_DEFAULT),
                'Role' => 'employee',
                'Status' => 'active',
            ];
            $db->table('users')->insert($userData);
            if ($db->transStatus() === false) {
                throw new \RuntimeException('Không thể tạo tài khoản.');
            }
            $data['MaTK'] = $db->insertID();
            if (!$this->nhanVienModel->insert($data)) {
                $db->transRollback();
                return redirect()->to(base_url('nhan-vien'))
                    ->withInput()
                    ->with('errors', $this->nhanVienModel->errors())
                    ->with('showCreateModal', true);
            }
            if ($db->transStatus() === false) {
                throw new \RuntimeException('Không thể thêm nhân viên.');
            }
            $db->transCommit();
            return redirect()->to(base_url('nhan-vien'))
                ->with('success', 'Thêm nhân viên thành công');
        } catch (\Throwable $e) {
            $db->transRollback();

            return redirect()->to(base_url('nhan-vien'))
                ->withInput()
                ->with('errors', ['general' => 'Có lỗi xảy ra khi thêm nhân viên.'])
                ->with('showCreateModal', true);
        }
    }
    public function detail($id)
    {
        if (!$this->isValidId($id)) {
            return redirect()->to(base_url('nhan-vien'))
                ->with('error', 'Mã nhân viên không hợp lệ');
        }
        $employees = $this->nhanVienModel->find($id);
        if (!$employees) {
            return redirect()->to(base_url('nhan-vien'))
                ->with('error', 'Không tìm thấy nhân viên');
        }
        $data = $this->getListData();
        $data['employees'] = $employees;
        return view('nhan_vien/index', $data);
    }
    public function edit()
    {
        $id =  $this->request->getPost('MaNV');
        if (!$this->isValidId($id)) {
            return redirect()->to(base_url('nhan-vien'))
                ->with('error', 'Mã nhân viên không hợp lệ');
        }
        $employeesEdit = $this->nhanVienModel->find($id);
        if (!$employeesEdit) {
            return redirect()->to(base_url('nhan-vien'))
                ->with('error', 'Không tìm thấy nhân viên');
        }
        $data = $this->getListData();
        $data['employeesEdit'] = $employeesEdit;
        $data['showEditModal'] = true;
        return view('nhan_vien/index', $data);
    }
    public function update($id)
    {
        if (!$this->isValidId($id)) {
            return redirect()->to(base_url('nhan-vien'))
                ->with('error', 'Mã nhân viên không hợp lệ');
        }
        $employees = $this->nhanVienModel->find($id);
        if (!$employees) {
            return redirect()->to(base_url('nhan-vien'))
                ->with('error', 'Không tìm thấy nhân viên');
        }
        $data = $this->request->getPost() ?? [];
        foreach ($data as $key => $value) {
            if (is_string($value)) {
                $data[$key] = trim($value);
            }
        }
        if (($data['ChucVu'] ?? '') === '') {
            $data['ChucVu'] = null;
        }
        unset($data['MaNV']);
        $this->nhanVienModel->setRulesForUpdate($id);

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            if (!$this->nhanVienModel->update($id, $data)) {
                $db->transRollback();

                return redirect()->to(base_url('nhan-vien'))
                    ->withInput()
                    ->with('employeesEdit', $employees)
                    ->with('showEditModal', true)
                    ->with('errors', $this->nhanVienModel->errors());
            }
            //nếu nhân viên trạng thái đã nghi thì khóa tk
            if (($data['Status'] ?? $employees['Status']) === 'da_nghi') {
                $db->table('users')->where('MaTK', $employees['MaTK'])
                    ->update(['Status' => 'inactive']);
            }
            if ($db->transStatus() === false) {
                throw new \RuntimeException('Cập nhật thất bại');
            }
            $db->transCommit();

            return redirect()->to(base_url('nhan-vien'))
                ->with('success', 'Cập nhật nhân viên thành công');
        } catch (\Throwable $e) {
            $db->transRollback();

            return redirect()->to(base_url('nhan-vien'))
                ->with('error', 'Có lỗi xảy ra khi cập nhật nhân viên');
        }
    }
    public function delete($id)
    {
        if (!$this->isValidId($id)) {
            return redirect()->to(base_url('nhan-vien'))
                ->with('error', 'Mã nhân viên không hợp lệ');
        }
        $employees = $this->nhanVienModel->find($id);
        if (!$employees) {
            return redirect()->to(base_url('nhan-vien'))
                ->with('error', 'Không tìm thấy nhân viên');
        }
        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            // Xóa mềm nhân viên
            if (!$this->nhanVienModel->delete($id)) {
                throw new \RuntimeException('Xóa nhân viên thất bại');
            }

            // Khóa tài khoản tương ứng
            $db->table('users')
                ->where('MaTK', $employees['MaTK'])
                ->update(['Status' => 'inactive']);

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Xóa nhân viên thất bại');
            }

            $db->transCommit();

            return redirect()->to(base_url('nhan-vien'))
                ->with('success', 'Xóa nhân viên thành công');
        } catch (\Throwable $e) {
            $db->transRollback();

            return redirect()->to(base_url('nhan-vien'))
                ->with('error', 'Có lỗi xảy ra khi xóa nhân viên');
        }
    }
    public function trash()
    {
        $data = $this->getListData(true);
        return view('nhan_vien/index', $data);
    }

    // Khôi phục nhân viên
    public function restore($id)
    {
        if (!$this->isValidId($id)) {
            return redirect()->to(base_url('nhan-vien/trash'))
                ->with('error', 'Mã nhân viên không hợp lệ');
        }

        $employees = $this->nhanVienModel->onlyDeleted()->find($id);

        if (!$employees) {
            return redirect()->to(base_url('nhan-vien/trash'))
                ->with('error', 'Không tìm thấy nhân viên trong thùng rác');
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $result = $this->nhanVienModel->builder()
                ->where('MaNV', $id)
                ->where('deleted_at IS NOT NULL')
                ->update(['deleted_at' => null]);

            if (!$result) {
                throw new \RuntimeException('Khôi phục nhân viên thất bại');
            }

            // Mở hoặc khóa tài khoản theo trạng thái nhân viên
            $db->table('users')
                ->where('MaTK', $employees['MaTK'])
                ->update([
                    'Status' => $employees['Status'] === 'dang_lam'
                        ? 'active'
                        : 'inactive'
                ]);

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Khôi phục nhân viên thất bại');
            }

            $db->transCommit();

            return redirect()->to(base_url('nhan-vien/trash'))
                ->with('success', 'Khôi phục nhân viên thành công');
        } catch (\Throwable $e) {
            $db->transRollback();

            return redirect()->to(base_url('nhan-vien/trash'))
                ->with('error', 'Có lỗi xảy ra khi khôi phục nhân viên');
        }
    }

    // Xóa vĩnh viễn
    public function forceDelete($id)
    {
        if (!$this->isValidId($id)) {
            return redirect()->to(base_url('nhan-vien/trash'))
                ->with('error', 'Mã nhân viên không hợp lệ');
        }

        $employees = $this->nhanVienModel->onlyDeleted()->find($id);

        if (!$employees) {
            return redirect()->to(base_url('nhan-vien/trash'))
                ->with('error', 'Không tìm thấy nhân viên trong thùng rác');
        }

        // Kiểm tra nhân viên có đang được sử dụng trong lịch sử bảo trì
        $db = \Config\Database::connect();

        $hasMaintenance = $db->table('lichsubaotri')
            ->where('NguoiXuLy', $employees['MaNV'])
            ->countAllResults();

        if ($hasMaintenance > 0) {
            return redirect()->to(base_url('nhan-vien/trash'))
                ->with('error', 'Không thể xóa vĩnh viễn vì nhân viên đang được sử dụng trong lịch sử bảo trì');
        }

        $db->transBegin();

        try {
            if (!$this->nhanVienModel->delete($id, true)) {
                throw new \RuntimeException('Xóa vĩnh viễn nhân viên thất bại');
            }

            // Xóa tài khoản tương ứng
            $db->table('users')
                ->where('MaTK', $employees['MaTK'])
                ->delete();

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Xóa vĩnh viễn nhân viên thất bại');
            }

            $db->transCommit();

            return redirect()->to(base_url('nhan-vien/trash'))
                ->with('success', 'Đã xóa vĩnh viễn nhân viên');
        } catch (\Throwable $e) {
            $db->transRollback();

            return redirect()->to(base_url('nhan-vien/trash'))
                ->with('error', 'Không thể xóa vĩnh viễn nhân viên');
        }
    }
    // ham dung chung                                                         
    private function isValidId($id): bool
    {
        return ctype_digit((string) $id) && (int) $id > 0;
    }
    private function getListData(bool $onlyDeleted = false): array
    {
        $model = new NhanVienModel();

        if ($onlyDeleted) {
            $model->onlyDeleted();
        }

        $nhanVien = $model
            ->orderBy('MaNV', 'DESC')
            ->paginate(10);

        $trashModel = new NhanVienModel();
        $countTrash = $trashModel->onlyDeleted()->countAllResults();

        return [
            'currentPage' => 'nhan-vien',
            'nhanVien' => $nhanVien,
            'pager' => $model->pager,
            'isTrash' => $onlyDeleted,
            'countTrash' => $countTrash,
        ];
    }
}
