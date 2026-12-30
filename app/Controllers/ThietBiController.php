<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ThietBiModel;
use App\Models\DanhMucModel;
use App\Models\NhaCungCapModel;
use CodeIgniter\HTTP\ResponseInterface;

class ThietBiController extends BaseController
{
	protected ThietBiModel $thietBiModel;
	protected DanhMucModel $danhMucModel;
	protected NhaCungCapModel $nhaCungCapModel;

	public function __construct()
	{
		$this->thietBiModel = new ThietBiModel();
		$this->danhMucModel = new DanhMucModel();
		$this->nhaCungCapModel = new NhaCungCapModel();
	}
	public function index()
	{
		$filters = [
			'keyword'  => trim($this->request->getGet('keyword') ?? ''),
			'category' => trim($this->request->getGet('category') ?? ''),
			'status'   => trim($this->request->getGet('status') ?? ''),
			'supplier' => trim($this->request->getGet('supplier') ?? ''),
			'brand'    => trim($this->request->getGet('brand') ?? ''),
		];

		$data = $this->getListData(false, $filters);
		$data['errorsCreate'] = session()->getFlashdata('errorsCreate');
		$data['errorsEdit'] = session()->getFlashdata('errorsEdit');
		$data['deviceEdit'] = session()->getFlashdata('deviceEdit');
		$data['showCreateModal'] = session()->getFlashdata('showCreateModal') ?? false;
		$data['showEditModal'] = session()->getFlashdata('showEditModal') ?? false;

		return view('thiet_bi/index', $data);
	}
	public function filter()
	{
		$filters = [
			'keyword'  => trim($this->request->getGet('keyword') ?? ''),
			'category' => trim($this->request->getGet('category') ?? ''),
			'status'   => trim($this->request->getGet('status') ?? ''),
			'supplier' => trim($this->request->getGet('supplier') ?? ''),
			'brand'    => trim($this->request->getGet('brand') ?? ''),
		];

		$isTrash = $this->request->getGet('trash') === '1';
		$data = $this->getListData($isTrash, $filters);

		return $this->response->setJSON([
			'success' => true,
			'devices' => $data['thietBi'],
			'pager'   => $data['pager']->links('default', 'bootstrap_custom'),
		]);
	}
	public function store()
	{
		$data = $this->normalizeData($this->request->getPost());

		// Không nhận mã thiết bị và trạng thái từ form
		unset($data['MaTB'], $data['TrangThai']);

		// Trạng thái mặc định
		$data['TrangThai'] = 'co_san';

		// Kiểm tra điều kiện ngày
		$errors = $this->kiemTraNgay($data);

		if (!empty($errors)) {
			return redirect()->to(base_url('thiet-bi'))
				->withInput()
				->with('errorsCreate', $errors)
				->with('showCreateModal', true);
		}

		// Thiết lập validation cho thêm mới
		$this->thietBiModel->setRulesForInsert();

		// upload ảnh
		$uploadedImage = null;
		try {
			$uploadedImage = $this->uploadDeviceImage($this->request->getFile('HinhAnh'));

			$data['HinhAnh'] = $uploadedImage;

			if (!$this->thietBiModel->insert($data)) {
				if ($uploadedImage !== null) {
					$imagePath = FCPATH .  $uploadedImage;
					if (is_file($imagePath)) {
						unlink($imagePath);
					}
				}
				return redirect()->to(base_url('thiet-bi'))
					->withInput()
					->with('errorsCreate', $this->thietBiModel->errors())
					->with('showCreateModal', true);
			}
		} catch (\RuntimeException $e) {
			return redirect()->to(base_url('thiet-bi'))
				->withInput()
				->with('errorsCreate', ['HinhAnh' => $e->getMessage()])
				->with('showCreateModal', true);
		}

		return redirect()->to(base_url('thiet-bi'))
			->with('success', 'Thêm thiết bị thành công!');
	}

	public function detail($id)
	{
		if (!$this->isValidId($id)) {
			return redirect()->to(base_url('thiet-bi'))
				->with('error', 'Mã thiết bị không hợp lệ!');
		}

		$device = $this->thietBiModel
			->select('thietbi.*, danhmuc.TenDanhMuc, nhacungcap.TenNCC')
			->join('danhmuc', 'danhmuc.MaDanhMuc = thietbi.MaDanhMuc')
			->join('nhacungcap', 'nhacungcap.MaNCC = thietbi.MaNCC', 'left')
			->find($id);

		if (!$device) {
			return redirect()->to(base_url('thiet-bi'))
				->with('error', 'Không tìm thấy thiết bị!');
		}

		$data = $this->getListData();
		$data['device'] = $device;

		return view('thiet_bi/index', $data);
	}

	public function edit()
	{
		$id = $this->request->getPost('MaTB');

		if (!$this->isValidId($id)) {
			return redirect()->to(base_url('thiet-bi'))
				->with('error', 'Mã thiết bị không hợp lệ!');
		}

		$deviceEdit = $this->thietBiModel->find($id);

		if (!$deviceEdit) {
			return redirect()->to(base_url('thiet-bi'))
				->with('error', 'Không tìm thấy thiết bị!');
		}

		$data = $this->getListData();

		$data['deviceEdit'] = $deviceEdit;
		$data['showEditModal'] = true;

		return redirect()->to(base_url('thiet-bi'))
			->with('deviceEdit', $deviceEdit)
			->with('showEditModal', true);
	}


	public function update($id)
	{
		if (!$this->isValidId($id)) {
			return redirect()->to(base_url('thiet-bi'))
				->with('error', 'Mã thiết bị không hợp lệ!');
		}

		$device = $this->thietBiModel->find($id);

		if (!$device) {
			return redirect()->to(base_url('thiet-bi'))
				->with('error', 'Không tìm thấy thiết bị!');
		}

		$data = $this->normalizeData($this->request->getPost());

		// Không nhận mã chính và trạng thái từ form
		unset($data['MaTB'], $data['TrangThai']);

		// Giữ nguyên mã tài sản hiện tại
		$data['MaTaiSan'] = $device['MaTaiSan'];

		// Kiểm tra điều kiện ngày
		$errors = $this->kiemTraNgay($data);

		if (!empty($errors)) {
			return redirect()->to(base_url('thiet-bi'))
				->withInput()
				->with('errorsEdit', $errors)
				->with('deviceEdit', array_merge($device, $data))
				->with('showEditModal', true);
		}

		// Thiết lập validation cho cập nhật
		$this->thietBiModel->setRulesForUpdate((int) $id);
		//upload anh
		$uploadedImage = null;
		try {
			$uploadedImage = $this->uploadDeviceImage($this->request->getFile('HinhAnh'));

			if ($uploadedImage !== null) {
				$data['HinhAnh'] = $uploadedImage;
			} else {
				$data['HinhAnh'] = $device['HinhAnh'];
			}

			if (!$this->thietBiModel->update($id, $data)) {

				if ($uploadedImage !== null) {
					$newImagePath = FCPATH . $uploadedImage;
					if (is_file($newImagePath)) {
						unlink($newImagePath);
					}
				}
				return redirect()->to(base_url('thiet-bi'))
					->withInput()
					->with('errorsEdit', $this->thietBiModel->errors())
					->with('deviceEdit', array_merge($device, $data, ['HinhAnh' => $device['HinhAnh']]))
					->with('showEditModal', true);
			}

			if ($uploadedImage !== null && !empty($device['HinhAnh'])) {
				$oldImagePath = FCPATH . $device['HinhAnh'];
				if (is_file($oldImagePath)) {
					unlink($oldImagePath);
				}
			}
		} catch (\RuntimeException $e) {

			return redirect()->to(base_url('thiet-bi'))
				->withInput()
				->with('errorsEdit', ['HinhAnh' => $e->getMessage()])
				->with('deviceEdit', array_merge($device, $data))
				->with('showEditModal', true);
		}
		return redirect()->to(base_url('thiet-bi'))
			->with('success', 'Cập nhật thiết bị thành công!');
	}

	public function delete($id)
	{
		if (!$this->isValidId($id)) {
			return redirect()->to(base_url('thiet-bi'))
				->with('error', 'Mã thiết bị không hợp lệ!');
		}

		$device = $this->thietBiModel->find($id);

		if (!$device) {
			return redirect()->to(base_url('thiet-bi'))
				->with('error', 'Không tìm thấy thiết bị!');
		}
		if ($device['TrangThai'] !== 'co_san') {
			return redirect()->back()->with(
				'error',
				'Chỉ được xóa thiết bị đang ở trạng thái có sẵn.'
			);
		}

		if (!$this->thietBiModel->delete($id)) {
			return redirect()->to(base_url('thiet-bi'))
				->with('error', 'Xóa thiết bị thất bại!');
		}

		return redirect()->to(base_url('thiet-bi'))
			->with('success', 'Xóa thiết bị thành công!');
	}
	public function trash()
	{
		$data = $this->getListData(true);

		return view('thiet_bi/index', $data);
	}
	// Khôi phục thiết bị
	public function restore($id)
	{
		if (!$this->isValidId($id)) {
			return redirect()->to(base_url('thiet-bi/trash'))
				->with('error', 'Mã thiết bị không hợp lệ!');
		}

		$device = $this->thietBiModel->onlyDeleted()->find($id);

		if (!$device) {
			return redirect()->to(base_url('thiet-bi/trash'))
				->with('error', 'Không tìm thấy thiết bị trong thùng rác!');
		}

		$result = $this->thietBiModel->builder()
			->where('MaTB', $id)
			->where('deleted_at IS NOT NULL')
			->update(['deleted_at' => null]);

		if (!$result) {
			return redirect()->to(base_url('thiet-bi/trash'))
				->with('error', 'Khôi phục thiết bị thất bại!');
		}

		return redirect()->to(base_url('thiet-bi/trash'))
			->with('success', 'Khôi phục thiết bị thành công!');
	}
	// Xóa vĩnh viễn thiết bị
	public function forceDelete($id)
	{
		if (!$this->isValidId($id)) {
			return redirect()->to(base_url('thiet-bi/trash'))
				->with('error', 'Mã thiết bị không hợp lệ!');
		}

		$device = $this->thietBiModel->onlyDeleted()->find($id);

		if (!$device) {
			return redirect()->to(base_url('thiet-bi/trash'))
				->with('error', 'Không tìm thấy thiết bị trong thùng rác!');
		}

		// Kiểm tra lịch sử bảo trì đang tham chiếu thiết bị
		$hasMaintenance = db_connect()
			->table('lichsubaotri')
			->where('MaTB', $id)
			->countAllResults();

		if ($hasMaintenance > 0) {
			return redirect()->to(base_url('thiet-bi/trash'))
				->with('error', 'Không thể xóa vĩnh viễn vì thiết bị đang có lịch sử bảo trì!');
		}
		$hasCapPhat = db_connect()->table('chitietcapphat')
			->where('MaTB', $id)
			->countAllResults();

		if ($hasCapPhat > 0) {
			return redirect()->to(base_url('thiet-bi/trash'))->with(
				'error',
				'Không thể xóa vĩnh viễn thiết bị đã có lịch sử cấp phát.'
			);
		}

		if (!$this->thietBiModel->delete($id, true)) {
			return redirect()->to(base_url('thiet-bi/trash'))
				->with('error', 'Xóa vĩnh viễn thiết bị thất bại!');
		}

		// Xóa ảnh thiết bị
		if (!empty($device['HinhAnh'])) {
			$imagePath = FCPATH . $device['HinhAnh'];

			if (is_file($imagePath)) {
				unlink($imagePath);
			}
		}

		return redirect()->to(base_url('thiet-bi/trash'))
			->with('success', 'Đã xóa vĩnh viễn thiết bị!');
	}
	// hàm dùng chung
	private function getListData(bool $onlyDeleted = false, array $filters = []): array
	{
		$defaultFilters = [
			'keyword'  => '',
			'category' => '',
			'status'   => '',
			'supplier' => '',
			'brand'    => '',
		];

		$filters = array_merge($defaultFilters, $filters);

		$model = new ThietBiModel();

		if ($onlyDeleted) {
			$model->onlyDeleted();
		}

		$builder = $model
			->select('thietbi.*, danhmuc.TenDanhMuc, nhacungcap.TenNCC')
			->join('danhmuc', 'danhmuc.MaDanhMuc = thietbi.MaDanhMuc')
			->join('nhacungcap', 'nhacungcap.MaNCC = thietbi.MaNCC', 'left');

		if (!$onlyDeleted) {
			// Tìm kiếm
			if ($filters['keyword'] !== '') {
				$builder->groupStart()
					->like('thietbi.MaTaiSan', $filters['keyword'])
					->orLike('thietbi.TenThietBi', $filters['keyword'])
					->orLike('thietbi.Model', $filters['keyword'])
					->groupEnd();
			}
			$statusList = [
				'co_san',
				'cho_ban_giao',
				'dang_su_dung',
				'hong',
				'bao_tri',
				'mat',
			];
			// Lọc danh mục
			if ($filters['category'] !== '') {
				$builder->where('thietbi.MaDanhMuc', $filters['category']);
			}

			// Lọc trạng thái
			if (in_array($filters['status'], $statusList, true)) {
				$builder->where('thietbi.TrangThai', $filters['status']);
			}

			// Lọc nhà cung cấp
			if ($filters['supplier'] !== '') {
				$builder->where('thietbi.MaNCC', $filters['supplier']);
			}

			// Lọc thương hiệu
			if ($filters['brand'] !== '') {
				$builder->like('thietbi.ThuongHieu', $filters['brand']);
			}
		}
		$trashModel = new ThietBiModel();
		$countTrash = $trashModel->onlyDeleted()->countAllResults();

		return [
			'currentPage' => 'thiet-bi',
			'thietBi' => $builder
				->orderBy('thietbi.MaTB', 'DESC')
				->paginate(10),

			'pager' => $model->pager,
			'danhMuc' => $this->danhMucModel->findAll(),
			'nhaCungCap' => $this->nhaCungCapModel->findAll(),

			'filters' => $filters,
			'device' => null,
			'deviceEdit' => null,
			'showEditModal' => false,
			'isTrash'     => $onlyDeleted,
			'countTrash'  => $countTrash,
		];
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
			'MaNCC',
			'ThuongHieu',
			'Model',
			'SoSerial',
			'NgayMua',
			'GiaMua',
			'HanBaoHanh',
			'MoTa',
		];

		// Chuyển chuỗi rỗng thành NULL
		foreach ($optionalFields as $field) {
			if (($data[$field] ?? '') === '') {
				$data[$field] = null;
			}
		}
		return $data;
	}
	private function kiemTraNgay(array $data): array
	{
		$errors = [];

		$ngayMua = $data['NgayMua'] ?? null;
		$hanBaoHanh = $data['HanBaoHanh'] ?? null;

		// Có hạn bảo hành thì phải có ngày mua
		if (!empty($hanBaoHanh) && empty($ngayMua)) {
			$errors['NgayMua'] =
				'Vui lòng nhập ngày mua khi có hạn bảo hành.';
		}

		// Hạn bảo hành không được trước ngày mua
		if (!empty($ngayMua) && !empty($hanBaoHanh) && $hanBaoHanh < $ngayMua) {
			$errors['HanBaoHanh'] = 'Hạn bảo hành không được trước ngày mua.';
		}

		return $errors;
	}
	private function isValidId($id): bool
	{
		return ctype_digit((string) $id) && (int) $id > 0;
	}
	private function uploadDeviceImage($file): ?string
	{
		if (!$file || $file->getError() === UPLOAD_ERR_NO_FILE) {
			return null;
		}

		if (!$file->isValid()) {
			throw new \RuntimeException('Upload ảnh thất bại');
		}

		$allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

		if (!in_array($file->getMimeType(), $allowedTypes, true)) {
			throw new \RuntimeException('Chỉ chấp nhận ảnh JPG, PNG hoặc WEBP.');
		}

		if ($file->getSize() > 5 * 1024 * 1024) {
			throw new \RuntimeException('Dung lượng ảnh tối đa là 5MB.');
		}

		$uploadPath = FCPATH . 'uploads/devices/';
		$newName = $file->getRandomName();
		if (!$file->move($uploadPath, $newName)) {
			throw new \RuntimeException('Không thể lưu ảnh thiết bị.');
		}

		return 'uploads/devices/' . $newName;
	}
}
