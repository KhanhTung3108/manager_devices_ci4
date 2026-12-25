<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\NhaCungCapModel;
use App\Models\ThietBiModel;
use CodeIgniter\HTTP\ResponseInterface;
use SebastianBergmann\Type\TrueType;

class NhaCungCapController extends BaseController
{
    protected $nhaCungCapModel;
    protected $thietBiModel;
    public function __construct()
    {
        $this->nhaCungCapModel = new NhaCungCapModel();
        $this->thietBiModel = new ThietBiModel();
    }
    public function index()
    {
        $data = $this->getListData();
        $data['showCreateModal'] =  session()->getFlashdata('showCreateModal') ?? false;
        $data['supplierEdit'] = session()->getFlashdata('supplierEdit');
        $data['showEditModal'] = session()->getFlashdata('showEditModal') ?? false;
        return view('nha_cung_cap/index', $data);
    }
    public function store()
    {
        $data = $this->request->getPost() ?? [];
        foreach ($data as $key => $value) {
            if (is_string($value)) {
                $data[$key] = trim($value);
            }
        }
        if (($data['DiaChi'] ?? '') === '') {
            $data['DiaChi'] = null;
        }
        if (($data['MoTa'] ?? '') === '') {
            $data['MoTa'] = null;
        }
        unset($data['MaNCC']);
        $this->nhaCungCapModel->setRulesForInsert();
        if (!$this->nhaCungCapModel->insert($data)) {
            return redirect()->to(base_url('nha-cung-cap'))
                ->withInput()
                ->with('errors', $this->nhaCungCapModel->errors())
                ->with('showCreateModal', true);
        }
        return redirect()->to(base_url('nha-cung-cap'))
            ->with('success', 'Thêm nhà cung cấp thành công');
    }
    public function detail($id)
    {
        if (!$this->isValidId($id)) {
            return redirect()->to(base_url('nha-cung-cap'))
                ->with('error', 'Mã nhà cung cấp không hợp lệ');
        }
        $supplier = $this->nhaCungCapModel->find($id);
        if (!$supplier) {
            return redirect()->to(base_url('nha-cung-cap'))
                ->with('error', 'Không tìm thấy nhà cung cấp');
        }
        $data = $this->getListData();
        $data['supplier'] = $supplier;
        return view('nha_cung_cap/index', $data);
    }
    public function edit()
    {
        $id = $this->request->getPost('MaNCC');

        if (!$this->isValidId($id)) {
            return redirect()->to(base_url('nha-cung-cap'))
                ->with('error', 'Mã nhà cung cấp không hợp lệ');
        }
        $supplierEdit = $this->nhaCungCapModel->find($id);
        if (!$supplierEdit) {
            return redirect()->to(base_url('nha-cung-cap'))
                ->with('error', 'Không tìm thấy nhà cung cấp');
        }

        $data = $this->getListData();

        $data['supplierEdit'] = $supplierEdit;
        $data['showEditModal'] = true;

        return view('nha_cung_cap/index', $data);
    }
    public function update($id)
    {
        if (!$this->isValidId($id)) {
            return redirect()->to(base_url('nha-cung-cap'))
                ->with('error', 'Mã nhà cung cấp không hợp lệ');
        }

        $supplier = $this->nhaCungCapModel->find($id);
        if (!$supplier) {
            return redirect()->to(base_url('nha-cung-cap'))
                ->with('error', 'Không tìm thấy nhà cung cấp');
        }
        $data = $this->request->getPost() ?? [];
        foreach ($data as $key => $value) {
            if (is_string($value)) {
                $data[$key] = trim($value);
            }
        }
        if (($data['DiaChi'] ?? '') === '') {
            $data['DiaChi'] = null;
        }
        if (($data['MoTa'] ?? '') === '') {
            $data['MoTa'] = null;
        }
        unset($data['MaNCC']);

        $this->nhaCungCapModel->setRulesForUpdate((int) $id);
        if (!$this->nhaCungCapModel->update($id, $data)) {
            return redirect()->to(base_url('nha-cung-cap'))
                ->withInput()
                ->with('errors', $this->nhaCungCapModel->errors())
                ->with('supplierEdit', array_merge($supplier, $data))
                ->with('showEditModal', true);
        }
        return redirect()->to(base_url('nha-cung-cap'))
            ->with('success', 'Cập nhật nhà cung cấp thành công!');
    }
    public function delete($id)
    {
        if (!$this->isValidId($id)) {
            return redirect()->to(base_url('nha-cung-cap'))
                ->with('error', 'Mã nhà cung cấp không hợp lệ');
        }
        $supplier = $this->nhaCungCapModel->find($id);
        if (!$supplier) {
            return redirect()->to(base_url('nha-cung-cap'))
                ->with('error', 'Không tìm thấy nhà cung cấp');
        }
        if (!$this->nhaCungCapModel->delete($id)) {
            return redirect()->to(base_url('nha-cung-cap'))
                ->with('error', 'Xóa nhà cung cấp thât bại');
        }
        return redirect()->to(base_url('nha-cung-cap'))
            ->with('success', 'Xóa nhà cung cấp thành công');
    }
    public function trash()
    {
        $data = $this->getListData(true);
        return view('nha_cung_cap/index', $data);
    }
    // Khôi phục nhà cung cấp
    public function restore($id)
    {
        if (!$this->isValidId($id)) {
            return redirect()->to(base_url('nha-cung-cap/trash'))
                ->with('error', 'Mã nhà cung cấp không hợp lệ');
        }

        $supplier = $this->nhaCungCapModel->onlyDeleted()->find($id);

        if (!$supplier) {
            return redirect()->to(base_url('nha-cung-cap/trash'))
                ->with('error', 'Không tìm thấy nhà cung cấp trong thùng rác');
        }

        $result = $this->nhaCungCapModel->builder()
            ->where('MaNCC', $id)
            ->where('deleted_at IS NOT NULL')
            ->update(['deleted_at' => null]);

        if (!$result) {
            return redirect()->to(base_url('nha-cung-cap/trash'))
                ->with('error', 'Khôi phục nhà cung cấp thất bại');
        }

        return redirect()->to(base_url('nha-cung-cap/trash'))
            ->with('success', 'Khôi phục nhà cung cấp thành công');
    }
    // Xóa vĩnh viễn
    public function forceDelete($id)
    {
        if (!$this->isValidId($id)) {
            return redirect()->to(base_url('nha-cung-cap/trash'))
                ->with('error', 'Mã nhà cung cấp không hợp lệ');
        }

        $supplier = $this->nhaCungCapModel->onlyDeleted()->find($id);

        if (!$supplier) {
            return redirect()->to(base_url('nha-cung-cap/trash'))
                ->with('error', 'Không tìm thấy nhà cung cấp trong thùng rác');
        }

        // Kiểm tra thiết bị đang tham chiếu nhà cung cấp
        $hasDevices = $this->thietBiModel->builder()
            ->where('MaNCC', $id)
            ->countAllResults();

        if ($hasDevices > 0) {
            return redirect()->to(base_url('nha-cung-cap/trash'))
                ->with('error', 'Không thể xóa vĩnh viễn vì nhà cung cấp đang được sử dụng bởi thiết bị');
        }

        if (!$this->nhaCungCapModel->delete($id, true)) {
            return redirect()->to(base_url('nha-cung-cap/trash'))
                ->with('error', 'Xóa vĩnh viễn nhà cung cấp thất bại');
        }

        return redirect()->to(base_url('nha-cung-cap/trash'))
            ->with('success', 'Đã xóa vĩnh viễn nhà cung cấp');
    }
    // ham dung chung                                                         
    private function isValidId($id): bool
    {
        return ctype_digit((string) $id) && (int) $id > 0;
    }
    private function getListData(bool $onlyDeleted = false): array
    {
        $model = new NhaCungCapModel();
        if ($onlyDeleted) {
            $model->onlyDeleted();
        }
        $nhaCungCap = $model
            ->orderBy('MaNCC', 'DESC')
            ->paginate(10);

        $trashModel = new NhaCungCapModel();
        $countTrash = $trashModel->onlyDeleted()->countAllResults();

        return [
            'currentPage' => 'nha-cung-cap',
            'nhaCungCap' => $nhaCungCap,
            'pager' => $model->pager,
            'isTrash'     => $onlyDeleted,
            'countTrash'  => $countTrash,
        ];
    }
}
