<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\DanhMucModel;

class DanhMucController extends BaseController
{
    protected DanhMucModel $danhMucModel;

    public function __construct()
    {
        $this->danhMucModel = new DanhMucModel();
    }
    public function index()
    {
        $data = $this->getListData();
        $data['categoryEdit'] = session()->getFlashdata('categoryEdit');
        $data['showEditModal'] = session()->getFlashdata('showEditModal') ?? false;
        $data['showCreateModal'] = session()->getFlashdata('showCreateModal') ?? false;
        return view('danh_muc/index', $data);
    }
    public function store()
    {
        $data = $this->request->getPost() ?? [];

        foreach ($data as $key => $value) {
            if (is_string($value)) {
                $data[$key] = trim($value);
            }
        }
        if (($data['MoTa'] ?? '') === '') {
            $data['MoTa'] = null;
        }
        unset($data['MaDanhMuc']);
        $this->danhMucModel->setRulesForInsert();
        if (!$this->danhMucModel->insert($data)) {
            return redirect()->to(base_url('danh-muc'))
                ->withInput()
                ->with('errors', $this->danhMucModel->errors())
                ->with('showCreateModal', true);
        }

        return redirect()->to(base_url('danh-muc'))
            ->with('success', 'Thêm danh mục thành công!');
    }
    public function detail($id)
    {
        if (!$this->isValidId($id)) {
            return redirect()->to(base_url('danh-muc'))
                ->with('error', 'Mã danh mục không hợp lệ');
        }

        $category = $this->danhMucModel->find($id);

        if (!$category) {
            return redirect()->to(base_url('danh-muc'))
                ->with('error', 'Không tìm thấy danh mục');
        }

        $data = $this->getListData();
        $data['category'] = $category;
        return view('danh_muc/index', $data);
    }
    public function edit()
    {
        $id = $this->request->getPost('MaDanhMuc');

        if (!$this->isValidId($id)) {
            return redirect()->to(base_url('danh-muc'))
                ->with('error', 'Mã danh mục không hợp lệ.');
        }

        $categoryEdit = $this->danhMucModel->find($id);

        if (!$categoryEdit) {
            return redirect()->to(base_url('danh-muc'))
                ->with('error', 'Không tìm thấy danh mục.');
        }

        $data = $this->getListData();

        $data['categoryEdit'] = $categoryEdit;
        $data['showEditModal'] = true;

        return view('danh_muc/index', $data);
    }
    public function update($id)
    {
        if (!$this->isValidId($id)) {
            return redirect()->to(base_url('danh-muc'))
                ->with('error', 'Mã danh mục không hợp lệ.');
        }

        // Kiểm tra danh mục có tồn tại không
        $category = $this->danhMucModel->find($id);

        if (!$category) {
            return redirect()->to(base_url('danh-muc'))
                ->with('error', 'Không tìm thấy danh mục.');
        }

        // Nhận và chuẩn hóa dữ liệu
        $data = $this->request->getPost() ?? [];

        foreach ($data as $key => $value) {
            if (is_string($value)) {
                $data[$key] = trim($value);
            }
        }

        if (($data['MoTa'] ?? '') === '') {
            $data['MoTa'] = null;
        }

        // Không cho phép thay đổi khóa chính
        unset($data['MaDanhMuc']);

        // Thiết lập validation dành cho Update
        $this->danhMucModel->setRulesForUpdate((int) $id);

        if (!$this->danhMucModel->update($id, $data)) {
            return redirect()->to(base_url('danh-muc'))
                ->withInput()
                ->with('errors', $this->danhMucModel->errors())
                ->with('categoryEdit', array_merge($category, $data))
                ->with('showEditModal', true);
        }

        return redirect()->to(base_url('danh-muc'))
            ->with('success', 'Cập nhật danh mục thành công!');
    }
    public function delete($id)
    {
        // Kiểm tra ID hợp lệ
        if (!$this->isValidId($id)) {
            return redirect()->to(base_url('danh-muc'))
                ->with('error', 'Mã danh mục không hợp lệ.');
        }

        // Kiểm tra danh mục có tồn tại không
        $category = $this->danhMucModel->find($id);

        if (!$category) {
            return redirect()->to(base_url('danh-muc'))
                ->with('error', 'Không tìm thấy danh mục.');
        }

        // Thực hiện xóa mềm
        if (!$this->danhMucModel->delete($id)) {
            return redirect()->to(base_url('danh-muc'))
                ->with('error', 'Xóa danh mục thất bại.');
        }

        // Thông báo thành công
        return redirect()->to(base_url('danh-muc'))
            ->with('success', 'Xóa danh mục thành công!');
    }
    public function restore($id)
    {
        if (!$this->isValidId($id)) {
            return redirect()->to(base_url('danh-muc/trash'))
                ->with('error', 'Mã danh mục không hợp lệ.');
        }

        $category = $this->danhMucModel->onlyDeleted()->find($id);

        if (!$category) {
            return redirect()->to(base_url('danh-muc/trash'))
                ->with('error', 'Không tìm thấy danh mục đã xóa.');
        }

        $result = db_connect()->table('danhmuc')
            ->where('MaDanhMuc', $id)
            ->where('deleted_at IS NOT NULL')
            ->update(['deleted_at' => null]);

        if (!$result) {
            return redirect()->to(base_url('danh-muc/trash'))
                ->with('error', 'Khôi phục danh mục thất bại.');
        }

        return redirect()->to(base_url('danh-muc/trash'))
            ->with('success', 'Khôi phục danh mục thành công!');
    }
    public function forceDelete($id)
    {
        if (!$this->isValidId($id)) {
            return redirect()->to(base_url('danh-muc/trash'))
                ->with('error', 'Mã danh mục không hợp lệ.');
        }

        $category = $this->danhMucModel->onlyDeleted()->find($id);

        if (!$category) {
            return redirect()->to(base_url('danh-muc/trash'))
                ->with('error', 'Không tìm thấy danh mục đã xóa.');
        }

        $hasDevices = db_connect()->table('thietbi')
            ->where('MaDanhMuc', $id)
            ->countAllResults();

        if ($hasDevices > 0) {
            return redirect()->to(base_url('danh-muc/trash'))
                ->with('error', 'Không thể xóa vì vẫn còn thiết bị thuộc danh mục này.');
        }

        if (!$this->danhMucModel->delete($id, true)) {
            return redirect()->to(base_url('danh-muc/trash'))
                ->with('error', 'Xóa vĩnh viễn danh mục thất bại.');
        }

        return redirect()->to(base_url('danh-muc/trash'))
            ->with('success', 'Xóa vĩnh viễn danh mục thành công!');
    }
    // ham dung chung
    private function isValidId($id): bool
    {
        return ctype_digit((string) $id) && (int) $id > 0;
    }
    private function getListData(bool $onlyDeleted = false): array
    {
        $model = new DanhMucModel();

        if ($onlyDeleted) {
            $model->onlyDeleted();
        }

        $trashModel = new DanhMucModel();
        $countTrash = $trashModel->onlyDeleted()->countAllResults();

        return [
            'currentPage' => 'danh-muc',
            'danhmuc' => $model
                ->orderBy('MaDanhMuc', 'DESC')
                ->paginate(10),
            'pager' => $model->pager,
            'isTrash' => $onlyDeleted,
            'countTrash'  => $countTrash,
        ];
    }
    public function trash()
    {
        $data = $this->getListData(true);
        return view('danh_muc/index', $data);
    }
}
