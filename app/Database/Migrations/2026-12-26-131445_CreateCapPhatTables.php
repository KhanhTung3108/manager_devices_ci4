<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCapPhatTables extends Migration
{
    public function up()
    {
        // phieu cap phat 
        $this->forge->addField([
            'MaPhieu' => [
                'type'           => 'INT',
                'auto_increment' => true,
            ],
            'MaNV' => [
                'type'     => 'INT',
            ],
            'NguoiCapPhat' => [
                'type'     => 'INT',
            ],
            'NgayCapPhat' => [
                'type' => 'DATETIME',
                'null' => true,
                'default' => null,
            ],
            'TrangThai' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'default'    => 'cho_ban_giao',
            ],
            'GhiChu' => [
                'type' => 'TEXT',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('MaPhieu', true);
        $this->forge->addKey('MaNV');
        $this->forge->addKey('NguoiCapPhat');

        $this->forge->addForeignKey(
            'MaNV',
            'nhanvien',
            'MaNV',
            'RESTRICT',
            'CASCADE'
        );

        $this->forge->addForeignKey(
            'NguoiCapPhat',
            'users',
            'MaTK',
            'RESTRICT',
            'CASCADE'
        );

        $this->forge->createTable('phieucapphat', true);


        // chi tiet cap phat 

        $this->forge->addField([
            'MaChiTiet' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'MaPhieu' => [
                'type'     => 'INT',

            ],
            'MaTB' => [
                'type'     => 'INT',

            ],
            'TinhTrangCap' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'TrangThai' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'default'    => 'cho_ban_giao',
            ],
            'NgayThuHoi' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'NguoiThuHoi' => [
                'type'     => 'INT',

                'null'     => true,
            ],
            'TinhTrangThuHoi' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'GhiChuThuHoi' => [
                'type' => 'TEXT',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('MaChiTiet', true);
        $this->forge->addKey('MaPhieu');
        $this->forge->addKey('MaTB');
        $this->forge->addKey('NguoiThuHoi');

        $this->forge->addForeignKey(
            'MaPhieu',
            'phieucapphat',
            'MaPhieu',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->addForeignKey(
            'MaTB',
            'thietbi',
            'MaTB',
            'RESTRICT',
            'CASCADE'
        );

        $this->forge->addForeignKey(
            'NguoiThuHoi',
            'users',
            'MaTK',
            'RESTRICT',
            'CASCADE'
        );

        $this->forge->createTable('chitietcapphat', true);

        $this->db->query("
            ALTER TABLE thietbi
            MODIFY TrangThai
            ENUM('co_san', 'dang_su_dung', 'bao_tri')
            NOT NULL DEFAULT 'co_san'
        ");
    }

    public function down()
    {
        $this->forge->dropTable('chitietcapphat', true);

        $this->forge->dropTable('phieucapphat', true);
        $this->db->query("
            ALTER TABLE thietbi
            MODIFY TrangThai
            ENUM('co_san', 'bao_tri')
            NOT NULL DEFAULT 'co_san'
        ");
    }
}
