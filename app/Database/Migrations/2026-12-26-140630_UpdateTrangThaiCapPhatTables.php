<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdateTrangThaiCapPhatTables extends Migration
{
    public function up()
    {
        $this->db->query("
            ALTER TABLE thietbi
            MODIFY TrangThai
            ENUM(
                'co_san',
                'cho_ban_giao',
                'dang_su_dung',
                'hong',
                'bao_tri',
                'mat'
            )
            NOT NULL DEFAULT 'co_san'
        ");

        // Trạng thái phiếu cấp phát
        $this->db->query("
            ALTER TABLE phieucapphat
            MODIFY TrangThai
            ENUM(
                'cho_ban_giao',
                'dang_su_dung',
                'thu_hoi_mot_phan',
                'da_thu_hoi',
                'da_huy'
            )
            NOT NULL DEFAULT 'cho_ban_giao'
        ");

        // Trạng thái chi tiết cấp phát
        $this->db->query("
            ALTER TABLE chitietcapphat
            MODIFY TrangThai
            ENUM(
                'cho_ban_giao',
                'dang_su_dung',
                'da_thu_hoi',
                'mat'
            )
            NOT NULL DEFAULT 'cho_ban_giao'
        ");
    }

    public function down()
    {
        // Khôi phục trạng thái thiết bị
        $this->db->query("
        ALTER TABLE thietbi
        MODIFY TrangThai
        ENUM('co_san', 'dang_su_dung', 'bao_tri')
        NOT NULL DEFAULT 'co_san'
    ");

        // Khôi phục trạng thái phiếu cấp phát
        $this->db->query("
        ALTER TABLE phieucapphat
        MODIFY TrangThai VARCHAR(30)
        NOT NULL DEFAULT 'cho_ban_giao'
    ");

        // Khôi phục trạng thái chi tiết cấp phát
        $this->db->query("
        ALTER TABLE chitietcapphat
        MODIFY TrangThai VARCHAR(30)
        NOT NULL DEFAULT 'cho_ban_giao'
    ");
    }
}
