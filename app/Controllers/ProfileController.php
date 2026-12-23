<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\NhanVienModel;
use App\Models\UserModel;
use CodeIgniter\HTTP\ResponseInterface;

class ProfileController extends BaseController
{
	protected NhanVienModel $nhanVienmodel;
	protected UserModel $userModel;
	function __construct()
	{
		$this->nhanVienmodel = new NhanVienModel();
		$this->userModel = new UserModel();
	}
	public function index()
	{
		$maTK = session()->get('MaTK');

		if (!$maTK || !session()->get('isLoggedIn')) {
			return redirect()->to(base_url('login'));
		}

		$user = $this->userModel->find($maTK);

		if (!$user) {
			session()->destroy();

			return redirect()->to(base_url('login'))
				->with('error', 'Tài khoản không tồn tại.');
		}

		$nhanVien = $this->nhanVienmodel
			->where('MaTK', $maTK)
			->first();

		return view('profile/index', [
			'user' => $user,
			'nhanVien' => $nhanVien
		]);
	}
	public function changePassword()
	{
		$maTK = session()->get('MaTK');
		if (!$maTK || !session()->get('isLoggedIn')) {
			return redirect()->to(base_url('login'));
		}
		$matKhauCu      = $this->request->getPost('MatKhauCu');
		$matKhauMoi     = $this->request->getPost('MatKhauMoi');
		$xacNhanMatKhau = $this->request->getPost('XacNhanMatKhau');

		$errors = [];

		if (empty($matKhauCu)) {
			$errors['MatKhauCu'] = 'Vui lòng nhập mật khẩu hiện tại.';
		}

		if (empty($matKhauMoi)) {
			$errors['MatKhauMoi'] = 'Vui lòng nhập mật khẩu mới.';
		} elseif (strlen($matKhauMoi) < 6) {
			$errors['MatKhauMoi'] = 'Mật khẩu phải từ 6 ký tự trở lên';
		}
		if (empty($xacNhanMatKhau)) {
			$errors['XacNhanMatKhau'] = 'Vui lòng xác nhận mật khẩu mới.';
		} elseif ($matKhauMoi !== $xacNhanMatKhau) {
			$errors['XacNhanMatKhau'] = 'Mật khẩu xác nhận không khớp.';
		}

		$user = $this->userModel->find($maTK);
		if (!$user) {
			session()->destroy();
			return redirect()->to(base_url('login'));
		}
		if (!empty($matKhauCu) && !password_verify($matKhauCu, $user['PassWord'])) {
			$errors['MatKhauCu'] = 'Mật khẩu hiện tại không chính xác.';
		}

		if (
			!empty($matKhauMoi) && password_verify($matKhauMoi, $user['PassWord'])
		) {
			$errors['MatKhauMoi'] = 'Mật khẩu mới phải khác mật khẩu hiện tại.';
		}

		if (!empty($errors)) {
			return redirect()->to(base_url('ho-so'))
				->with('errors', $errors)
				->with('activeTab', 'change-password');
		}

		$this->userModel->update($maTK, [
			'PassWord' => password_hash($matKhauMoi, PASSWORD_DEFAULT)
		]);

		session()->regenerate();

		return redirect()->to(base_url('ho-so'))
			->with('success', 'Đổi mật khẩu thành công!')
			->with('activeTab', 'personal-info');
	}
}
