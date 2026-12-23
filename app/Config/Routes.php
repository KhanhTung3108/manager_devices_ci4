<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('/danh-muc', 'DanhMucController::index');
$routes->get('/thiet-bi', 'ThietBiController::index');
$routes->get('/nha-cung-cap', 'NhaCungCapController::index');
$routes->get('/nhan-vien', 'NhanVienController::index');
$routes->get('/bao-tri', 'BaoTriController::index');

// thiết bị
$routes->post('thiet-bi/store', 'ThietBiController::store');

$routes->get('thiet-bi/detail/(:num)', 'ThietBiController::detail/$1');

$routes->post('thiet-bi/edit', 'ThietBiController::edit');
$routes->post('thiet-bi/update/(:num)', 'ThietBiController::update/$1');
$routes->post('thiet-bi/delete/(:num)', 'ThietBiController::delete/$1');

$routes->get('thiet-bi/filter', 'ThietBiController::filter');

// danh mục
$routes->post('danh-muc/store', 'DanhMucController::store');
$routes->get('danh-muc/detail/(:num)', 'DanhMucController::detail/$1');

$routes->post('danh-muc/edit', 'DanhMucController::edit');
$routes->post('danh-muc/update/(:num)', 'DanhMucController::update/$1');
$routes->post('danh-muc/delete/(:num)', 'DanhMucController::delete/$1');

// nhà cung cấp
$routes->post('nha-cung-cap/store', 'NhaCungCapController::store');
$routes->get('nha-cung-cap/detail/(:num)', 'NhaCungCapController::detail/$1');

$routes->post('nha-cung-cap/edit', 'NhaCungCapController::edit');
$routes->post('nha-cung-cap/update/(:num)', 'NhaCungCapController::update/$1');
$routes->post('nha-cung-cap/delete/(:num)', 'NhaCungCapController::delete/$1');

// nhân viên
$routes->post('nhan-vien/store', 'NhanVienController::store');
$routes->get('nhan-vien/detail/(:num)', 'NhanVienController::detail/$1');

$routes->post('nhan-vien/edit', 'NhanVienController::edit');
$routes->post('nhan-vien/update/(:num)', 'NhanVienController::update/$1');
$routes->post('nhan-vien/delete/(:num)', 'NhanVienController::delete/$1');

// bảo trì
$routes->post('bao-tri/store', 'BaoTriController::store');
$routes->get('bao-tri/detail/(:num)', 'BaoTriController::detail/$1');

$routes->post('bao-tri/edit', 'BaoTriController::edit');
$routes->post('bao-tri/update/(:num)', 'BaoTriController::update/$1');
$routes->post('bao-tri/delete/(:num)', 'BaoTriController::delete/$1');

$routes->get('xu-ly-bao-tri', 'BaoTriController::xuLy');
$routes->post('xu-ly-bao-tri/tiep-nhan', 'BaoTriController::tiepNhan');
$routes->post('xu-ly-bao-tri/hoan-thanh', 'BaoTriController::hoanThanh');

// login
$routes->get('login', 'AuthController::index');
$routes->post('login', 'AuthController::login');
$routes->get('logout', 'AuthController::logout');

$routes->get('ho-so', 'ProfileController::index');
$routes->post('doi-mat-khau', 'ProfileController::changePassword');

// tài khoản
$routes->get('tai-khoan', 'TaiKhoanController::index');
$routes->get('tai-khoan/detail/(:num)', 'TaiKhoanController::detail/$1');

$routes->post('tai-khoan/edit', 'TaiKhoanController::edit');
$routes->post('tai-khoan/update/(:num)', 'TaiKhoanController::update/$1');
$routes->post('tai-khoan/store', 'TaiKhoanController::store');
