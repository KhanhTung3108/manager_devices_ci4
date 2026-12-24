<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\NhanVienModel;
use CodeIgniter\HTTP\ResponseInterface;

class AuthController extends BaseController
{
  protected UserModel $userModel;
  public function __construct()
  {
    $this->userModel = new UserModel();
  }
  public function index()
  {
    if (session()->get('isLoggedIn')) {
      return redirect()->to(base_url('thiet-bi'));
    }

    return view('auth/login');
  }
  public function login()
  {
    $username = trim((string) $this->request->getPost('UserName'));
    $password = (string) $this->request->getPost('PassWord');

    $errors = [];

    if ($username === '') {
      $errors['UserName'] = 'Vui lòng nhập tên đăng nhập.';
    }

    if ($password === '') {
      $errors['PassWord'] = 'Vui lòng nhập mật khẩu.';
    }

    if (!empty($errors)) {
      return redirect()->back()
        ->withInput()
        ->with('validationErrors', $errors);
    }

    $user = $this->userModel
      ->where('UserName', $username)
      ->first();

    if (!$user || !password_verify($password, $user['PassWord'])) {
      return redirect()->back()
        ->withInput()
        ->with('validationErrors', [
          'PassWord' => 'Tên đăng nhập hoặc mật khẩu không chính xác.'
        ]);
    }

    if ($user['Status'] !== 'active') {
      return redirect()->back()
        ->withInput()
        ->with('validationErrors', ['PassWord' => 'Tài khoản của bạn hiện đã bị khóa.']);
    }

    $nhanVienModel = new NhanVienModel();

    $nhanVien = $nhanVienModel
      ->where('MaTK', $user['MaTK'])
      ->first();

    $hoTen = $nhanVien['HoTen'] ?? $user['UserName'];

    session()->regenerate();

    session()->set([
      'MaTK'         => $user['MaTK'],
      'UserName'     => $user['UserName'],
      'HoTen'        => $hoTen,
      'Role'         => $user['Role'],
      'IsSuperAdmin' => (int) ($user['IsSuperAdmin'] ?? 0),
      'isLoggedIn'   => true,
    ]);

    return redirect()->to(base_url('thiet-bi'))
      ->with('success', 'Đăng nhập thành công!');
  }
  public function logout()
  {
    session()->destroy();
    return redirect()->to(base_url('login'))
      ->with('success', 'Đăng xuất thành công!');
  }
}
