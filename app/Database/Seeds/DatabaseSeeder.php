<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 1. Danh mục thiết bị
        $this->db->table('danhmuc')->insertBatch([
            [
                'TenDanhMuc' => 'Máy tính',
                'MoTa' => 'Máy tính để bàn và máy tính xách tay'
            ],
            [
                'TenDanhMuc' => 'Thiết bị ngoại vi',
                'MoTa' => 'Chuột, bàn phím và các thiết bị ngoại vi'
            ],
            [
                'TenDanhMuc' => 'Thiết bị văn phòng',
                'MoTa' => 'Máy in, máy chiếu và thiết bị văn phòng'
            ],
            [
                'TenDanhMuc' => 'Thiết bị mạng',
                'MoTa' => 'Router, switch và thiết bị mạng'
            ],
        ]);

        // 2. Nhà cung cấp
        $this->db->table('nhacungcap')->insertBatch([
            [
                'TenNCC' => 'Công ty TNHH Công nghệ FPT',
                'SDT' => '02473007300',
                'Email' => 'contact@fpt.com.vn',
                'DiaChi' => 'Hà Nội',
                'MoTa' => 'Nhà cung cấp thiết bị công nghệ'
            ],
            [
                'TenNCC' => 'Công ty Cổ phần Thế Giới Số',
                'SDT' => '02435551234',
                'Email' => 'info@thegioiso.vn',
                'DiaChi' => 'Hà Nội',
                'MoTa' => 'Cung cấp máy tính và thiết bị văn phòng'
            ],
            [
                'TenNCC' => 'Công ty TNHH Thiết bị Minh Phát',
                'SDT' => '02838889999',
                'Email' => 'minhphat@example.com',
                'DiaChi' => 'TP. Hồ Chí Minh',
                'MoTa' => 'Cung cấp thiết bị mạng và ngoại vi'
            ],
        ]);

        // 3. Thiết bị
        $this->db->table('thietbi')->insertBatch([
            [
                'MaDanhMuc' => 1,
                'MaNCC' => 1,
                'MaTaiSan' => 'TB0001',
                'TenThietBi' => 'Laptop Dell Latitude 5440',
                'ThuongHieu' => 'Dell',
                'Model' => 'Latitude 5440',
                'SoSerial' => 'DELL5440001',
                'NgayMua' => '2026-01-10',
                'GiaMua' => 18500000,
                'HanBaoHanh' => '2029-01-10',
                'TrangThai' => 'co_san',
                'MoTa' => 'Laptop phục vụ công việc văn phòng'
            ],
            [
                'MaDanhMuc' => 1,
                'MaNCC' => 1,
                'MaTaiSan' => 'TB0002',
                'TenThietBi' => 'Laptop HP ProBook 450',
                'ThuongHieu' => 'HP',
                'Model' => 'ProBook 450 G10',
                'SoSerial' => 'HP4500002',
                'NgayMua' => '2026-02-15',
                'GiaMua' => 16900000,
                'HanBaoHanh' => '2029-02-15',
                'TrangThai' => 'co_san',
                'MoTa' => 'Laptop dành cho nhân viên'
            ],
            [
                'MaDanhMuc' => 1,
                'MaNCC' => 2,
                'MaTaiSan' => 'TB0003',
                'TenThietBi' => 'PC Dell OptiPlex 7010',
                'ThuongHieu' => 'Dell',
                'Model' => 'OptiPlex 7010',
                'SoSerial' => 'DELLPC003',
                'NgayMua' => '2026-03-01',
                'GiaMua' => 14500000,
                'HanBaoHanh' => '2029-03-01',
                'TrangThai' => 'co_san',
                'MoTa' => 'Máy tính để bàn phòng kỹ thuật'
            ],
            [
                'MaDanhMuc' => 2,
                'MaNCC' => 3,
                'MaTaiSan' => 'TB0004',
                'TenThietBi' => 'Chuột Logitech M331',
                'ThuongHieu' => 'Logitech',
                'Model' => 'M331',
                'SoSerial' => 'LOGI331004',
                'NgayMua' => '2026-03-10',
                'GiaMua' => 350000,
                'HanBaoHanh' => '2027-03-10',
                'TrangThai' => 'co_san',
                'MoTa' => 'Chuột không dây'
            ],
            [
                'MaDanhMuc' => 2,
                'MaNCC' => 3,
                'MaTaiSan' => 'TB0005',
                'TenThietBi' => 'Bàn phím Logitech K120',
                'ThuongHieu' => 'Logitech',
                'Model' => 'K120',
                'SoSerial' => 'LOGIK120005',
                'NgayMua' => '2026-04-05',
                'GiaMua' => 250000,
                'HanBaoHanh' => '2027-04-05',
                'TrangThai' => 'co_san',
                'MoTa' => 'Bàn phím có dây'
            ],
            [
                'MaDanhMuc' => 3,
                'MaNCC' => 2,
                'MaTaiSan' => 'TB0006',
                'TenThietBi' => 'Máy in Canon LBP 2900',
                'ThuongHieu' => 'Canon',
                'Model' => 'LBP 2900',
                'SoSerial' => 'CANON290006',
                'NgayMua' => '2026-05-12',
                'GiaMua' => 3200000,
                'HanBaoHanh' => '2027-05-12',
                'TrangThai' => 'co_san',
                'MoTa' => 'Máy in laser đen trắng'
            ],
            [
                'MaDanhMuc' => 4,
                'MaNCC' => 3,
                'MaTaiSan' => 'TB0007',
                'TenThietBi' => 'Router TP-Link AX3000',
                'ThuongHieu' => 'TP-Link',
                'Model' => 'AX3000',
                'SoSerial' => 'TPLINK300007',
                'NgayMua' => '2026-06-20',
                'GiaMua' => 1800000,
                'HanBaoHanh' => '2028-06-20',
                'TrangThai' => 'co_san',
                'MoTa' => 'Router Wi-Fi phục vụ văn phòng'
            ],
            [
                'MaDanhMuc' => 3,
                'MaNCC' => 2,
                'MaTaiSan' => 'TB0008',
                'TenThietBi' => 'Máy chiếu Epson EB-E01',
                'ThuongHieu' => 'Epson',
                'Model' => 'EB-E01',
                'SoSerial' => 'EPSON008',
                'NgayMua' => '2026-07-15',
                'GiaMua' => 8500000,
                'HanBaoHanh' => '2028-07-15',
                'TrangThai' => 'co_san',
                'MoTa' => 'Máy chiếu phòng họp'
            ],
        ]);
        $this->call('SuperAdminSeeder');
    }
}
