<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\NhaCungCapModel;
use CodeIgniter\HTTP\ResponseInterface;
use SebastianBergmann\Type\TrueType;

class NhaCungCapController extends BaseController
{
    protected $nhaCungCapModel;
    public function __construct()
    {
        $this->nhaCungCapModel = new NhaCungCapModel();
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
                ->with('errors', 'Mã nhà cung cấp không hợp lệ');
        }
        $supplier = $this->nhaCungCapModel->find($id);
        if (!$supplier) {
            return redirect()->to(base_url('nha-cung-cap'))
                ->with('errors', 'Không tìm thấy nhà cung cấp');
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
                ->with('errors', 'Mã nhà cung cấp không hợp lệ');
        }
        $supplierEdit = $this->nhaCungCapModel->find($id);
        if (!$supplierEdit) {
            return redirect()->to(base_url('nha-cung-cap'))
                ->with('errors', 'Không tìm thấy nhà cung cấp');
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
                ->with('errors', 'Mã nhà cung cấp không hợp lệ');
        }

        $supplier = $this->nhaCungCapModel->find($id);
        if (!$supplier) {
            return redirect()->to(base_url('nha-cung-cap'))
                ->with('errors', 'Không tìm thấy nhà cung cấp');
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
    public function delete($id) {
        if (!$this->isValidId($id)) {
            return redirect()->to(base_url('nha-cung-cap'))
                ->with('errors', 'Mã nhà cung cấp không hợp lệ');
        }
        $supplier = $this->nhaCungCapModel->find($id);
        if(!$supplier){
            return redirect()->to(base_url('nha-cung-cap'))
                ->with('errors', 'Không tìm thấy nhà cung cấp');
        }
        if(!$this->nhaCungCapModel->delete($id)){
            return redirect()->to(base_url('nha-cung-cap'))
                ->with('errors', 'Xóa nhà cung cấp thât bại');
        }
        return redirect()->to(base_url('nha-cung-cap'))
            ->with('success', 'Xóa nhà cung cấp thành công');
    }
    // ham dung chung                                                         
    private function isValidId($id): bool
    {
        return ctype_digit((string) $id) && (int) $id > 0;
    }
    private function getListData(): array
    {
        return [
            'currentPage' => 'nha-cung-cap',
            'nhaCungCap' => $this->nhaCungCapModel
                ->orderBy('MaNCC', 'DESC')
                ->paginate(10),
            'pager' => $this->nhaCungCapModel->pager,
        ];
    }
}
