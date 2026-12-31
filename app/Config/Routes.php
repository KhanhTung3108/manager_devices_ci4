<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('login', 'AuthController::index');
$routes->post('login', 'AuthController::login');

// CÁC CHỨC NĂNG YÊU CẦU ĐĂNG NHẬP

$routes->group('', ['filter' => 'auth'], static function ($routes) {

  // Dashboard
  $routes->get('/', 'Home::index');

  // Hồ sơ cá nhân
  $routes->get('ho-so', 'ProfileController::index');
  $routes->post('doi-mat-khau', 'ProfileController::changePassword');

  // Đăng xuất
  $routes->get('logout', 'AuthController::logout');

  $routes->get('thiet-bi', 'ThietBiController::index');
  $routes->get('thiet-bi/filter', 'ThietBiController::filter');

  $routes->get('bao-tri', 'BaoTriController::index');
  $routes->post('bao-tri/store', 'BaoTriController::store');
  $routes->get('thiet-bi/detail/(:num)', 'ThietBiController::detail/$1');

  $routes->get('bao-tri/detail/(:num)', 'BaoTriController::detail/$1');
  $routes->post('bao-tri/edit', 'BaoTriController::edit');
  $routes->post('bao-tri/update/(:num)', 'BaoTriController::update/$1');
  $routes->post('bao-tri/delete/(:num)', 'BaoTriController::delete/$1');

  $routes->get('cap-phat', 'CapPhatController::index');
  $routes->get('cap-phat/detail/(:num)', 'CapPhatController::detail/$1');
  $routes->get('cap-phat/filter', 'CapPhatController::filter');

  // admin
  $routes->group('', ['filter' => 'admin'], static function ($routes) {

    $routes->post('thiet-bi/store', 'ThietBiController::store');
    $routes->post('thiet-bi/edit', 'ThietBiController::edit');
    $routes->post('thiet-bi/update/(:num)', 'ThietBiController::update/$1');
    $routes->post('thiet-bi/delete/(:num)', 'ThietBiController::delete/$1');

    $routes->get('thiet-bi/trash', 'ThietBiController::trash');
    $routes->post('thiet-bi/restore/(:num)', 'ThietBiController::restore/$1');
    $routes->post('thiet-bi/force-delete/(:num)', 'ThietBiController::forceDelete/$1');

    $routes->get('danh-muc', 'DanhMucController::index');
    $routes->get('danh-muc/detail/(:num)', 'DanhMucController::detail/$1');

    $routes->post('danh-muc/store', 'DanhMucController::store');
    $routes->post('danh-muc/edit', 'DanhMucController::edit');
    $routes->post('danh-muc/update/(:num)', 'DanhMucController::update/$1');
    $routes->post('danh-muc/delete/(:num)', 'DanhMucController::delete/$1');

    $routes->get('danh-muc/trash', 'DanhMucController::trash');
    $routes->post('danh-muc/restore/(:num)', 'DanhMucController::restore/$1');
    $routes->post('danh-muc/force-delete/(:num)', 'DanhMucController::forceDelete/$1');

    $routes->get('nha-cung-cap', 'NhaCungCapController::index');
    $routes->get('nha-cung-cap/detail/(:num)', 'NhaCungCapController::detail/$1');

    $routes->post('nha-cung-cap/store', 'NhaCungCapController::store');
    $routes->post('nha-cung-cap/edit', 'NhaCungCapController::edit');
    $routes->post('nha-cung-cap/update/(:num)', 'NhaCungCapController::update/$1');
    $routes->post('nha-cung-cap/delete/(:num)', 'NhaCungCapController::delete/$1');

    $routes->get('nha-cung-cap/trash', 'NhaCungCapController::trash');
    $routes->post('nha-cung-cap/restore/(:num)', 'NhaCungCapController::restore/$1');
    $routes->post('nha-cung-cap/force-delete/(:num)', 'NhaCungCapController::forceDelete/$1');

    $routes->get('nhan-vien', 'NhanVienController::index');
    $routes->get('nhan-vien/detail/(:num)', 'NhanVienController::detail/$1');
    $routes->post('nhan-vien/store', 'NhanVienController::store');
    $routes->post('nhan-vien/edit', 'NhanVienController::edit');
    $routes->post('nhan-vien/update/(:num)', 'NhanVienController::update/$1');
    $routes->post('nhan-vien/delete/(:num)', 'NhanVienController::delete/$1');

    $routes->get('nhan-vien/trash', 'NhanVienController::trash');
    $routes->post('nhan-vien/restore/(:num)', 'NhanVienController::restore/$1');
    $routes->post('nhan-vien/force-delete/(:num)', 'NhanVienController::forceDelete/$1');



    $routes->get('xu-ly-bao-tri', 'BaoTriController::xuLy');
    $routes->post('xu-ly-bao-tri/tiep-nhan', 'BaoTriController::tiepNhan');
    $routes->post('xu-ly-bao-tri/hoan-thanh', 'BaoTriController::hoanThanh');

    $routes->get('tai-khoan', 'TaiKhoanController::index');
    $routes->get('tai-khoan/detail/(:num)', 'TaiKhoanController::detail/$1');

    $routes->post('tai-khoan/edit', 'TaiKhoanController::edit');
    $routes->post('tai-khoan/update/(:num)', 'TaiKhoanController::update/$1');

    $routes->post('store', 'CapPhatController::store');


    $routes->post('cap-phat/store', 'CapPhatController::store');
    $routes->get('cap-phat/edit/(:num)', 'CapPhatController::edit/$1');
    $routes->post('cap-phat/update/(:num)', 'CapPhatController::update/$1');
    $routes->post('cap-phat/huy/(:num)', 'CapPhatController::huy/$1');
    $routes->post('cap-phat/ban-giao/(:num)', 'CapPhatController::banGiao/$1');
    $routes->get('cap-phat/thu-hoi/(:num)', 'CapPhatController::getDataThuHoi/$1');
    $routes->post('cap-phat/thu-hoi/(:num)', 'CapPhatController::thuHoi/$1');
    $routes->get('cap-phat/export-excel', 'CapPhatController::exportExcel');
  });
});
