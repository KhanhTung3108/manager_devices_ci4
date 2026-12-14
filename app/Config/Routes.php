<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('/danh-muc', 'DanhMucController::index');
$routes->get('/thiet-bi', 'ThietBiController::index');
$routes->get('/nha-cung-cap', 'NhaCungCapController::index');
$routes->get('/nhan-vien', 'NhanVienController::index');
$routes->get('/bao-tri', 'BaoTriController::index');