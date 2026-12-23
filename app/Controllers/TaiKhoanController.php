<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\NhanVienModel;
use App\Models\UserModel;
use CodeIgniter\HTTP\ResponseInterface;

class TaiKhoanController extends BaseController
{
    protected UserModel $userModel;
    protected NhanVienModel $nhanVienModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->nhanVienModel = new NhanVienModel();
    }
    public function index()
    {
        $data = $this->getListData();
        $data['openCreate'] = session()->getFlashdata('openCreate') ?? false;
        
        $editId = session()->getFlashdata('editId');

        if ($editId && $this->isValidId($editId)) {
            $data['taiKhoanEdit'] = $this->userModel->find($editId);
        }
        return view('tai_khoan/index', $data);
    }
    public function store()
    {
        $data = [
            'UserName' => trim($this->request->getPost('UserName')),
            'PassWord' => $this->request->getPost('PassWord'),
            'Role'     => 'admin',
            'Status'   => 'active',
        ];

        $this->userModel->setRulesForInsert();

        $rules = [
            'ConfirmPassword' => [
                'label' => 'Xác nhận mật khẩu',
                'rules' => 'required|matches[PassWord]',
            ],
        ];

        $messages = [
            'ConfirmPassword' => [
                'required' => 'Vui lòng xác nhận mật khẩu.',
                'matches'  => 'Mật khẩu xác nhận không khớp.',
            ],
        ];

        if (!$this->userModel->validate($data)) {
            return redirect()->to(base_url('tai-khoan'))
                ->withInput()
                ->with('errors', $this->userModel->errors())
                ->with('openCreate', true);
        }

        if (!$this->validate($rules, $messages)) {
            return redirect()->to(base_url('tai-khoan'))
                ->withInput()
                ->with('errors', $this->validator->getErrors())
                ->with('openCreate', true);
        }

        $data['PassWord'] = password_hash($data['PassWord'], PASSWORD_DEFAULT);

        if (!$this->userModel->insert($data)) {
            return redirect()->to(base_url('tai-khoan'))
                ->withInput()
                ->with('errors', $this->userModel->errors())
                ->with('openCreate', true);
        }

        return redirect()->to(base_url('tai-khoan'))
            ->with('success', 'Thêm tài khoản Admin thành công.');
    }
    public function detail($id)
    {
        if (!$this->isValidId($id)) {
            return redirect()->to(base_url('tai-khoan'))
                ->with('error', 'Mã tài khoản không hợp lệ.');
        }

        $taiKhoan = $this->userModel
            ->select('users.MaTK, users.UserName, users.Role, users.Status, nhanvien.MaNhanSu, nhanvien.HoTen, nhanvien.Email, nhanvien.SDT, nhanvien.ChucVu')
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

        $data = $this->getListData();
        $data['taiKhoanEdit'] = $taiKhoan;

        return view('tai_khoan/index', $data);
    }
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

        $updateData = [
            'Role'   => $this->request->getPost('Role'),
            'Status' => $this->request->getPost('Status'),
        ];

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
    // hàm dùng chung
    private function isValidId($id): bool
    {
        return ctype_digit((string) $id) && (int) $id > 0;
    }
    private function getListData(): array
    {
        return [
            'currentPage' => 'tai-khoan',
            'taiKhoan' => $this->userModel
                ->select('users.MaTK, users.UserName, users.Role, users.Status, nhanvien.MaNhanSu, nhanvien.HoTen')
                ->join('nhanvien', 'nhanvien.MaTK = users.MaTK', 'left')
                ->orderBy('users.MaTK', 'DESC')
                ->paginate(10),
            'pager' => $this->userModel->pager,
        ];
    }
}
