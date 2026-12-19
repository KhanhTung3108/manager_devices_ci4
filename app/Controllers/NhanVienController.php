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
                ->with('errors', 'Mã nhân viên không hợp lệ');
        }
        $employees = $this->nhanVienModel->find($id);
        if (!$employees) {
            return redirect()->to(base_url('nhan-vien'))
                ->with('errors', 'Không tìm thấy nhân viên');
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
                ->with('errors', 'Mã nhân viên không hợp lệ');
        }
        $employeesEdit = $this->nhanVienModel->find($id);
        if (!$employeesEdit) {
            return redirect()->to(base_url('nhan-vien'))
                ->with('errors', 'Không tìm thấy nhân viên');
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
                ->with('errors', 'Mã nhân viên không hợp lệ');
        }
        $employees = $this->nhanVienModel->find($id);
        if (!$employees) {
            return redirect()->to(base_url('nhan-vien'))
                ->with('errors', 'Không tìm thấy nhân viên');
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
                ->with('errors', 'Có lỗi xảy ra khi cập nhật nhân viên');
        }
    }
    public function delete($id)
    {
        if (!$this->isValidId($id)) {
            return redirect()->to(base_url('nhan-vien'))
                ->with('errors', 'Mã nhân viên không hợp lệ');
        }
        $employees = $this->nhanVienModel->find($id);
        if (!$employees) {
            return redirect()->to(base_url('nhan-vien'))
                ->with('errors', 'Không tìm thấy nhân viên');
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
                ->with('errors', 'Có lỗi xảy ra khi xóa nhân viên');
        }
    }
    // ham dung chung                                                         
    private function isValidId($id): bool
    {
        return ctype_digit((string) $id) && (int) $id > 0;
    }
    private function getListData(): array
    {
        return [
            'currentPage' => 'nhan-vien',
            'nhanVien' => $this->nhanVienModel
                ->orderBy('MaNV', 'DESC')
                ->paginate(10),
            'pager' => $this->nhanVienModel->pager,
        ];
    }
}
