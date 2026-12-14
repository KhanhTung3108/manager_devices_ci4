<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class CreateLichSuBaoTriTable extends Migration
{
  public function up()
  {
    $this->forge->addField([
      'MaBaoTri' => ['type' => 'INT', 'auto_increment' => true],
      'MaTB' => ['type' => 'INT'],
      'NguoiBaoHong' => ['type' => 'INT', 'null' => true],
      'NguoiXuLy' => ['type' => 'INT', 'null' => true],
      'LoaiBaoTri' => ['type' => 'ENUM', 'constraint' => ['sua_chua', 'bao_duong']],
      'NoiDung' => ['type' => 'TEXT', 'null' => true],
      'NgayBaoTri' => ['type' => 'DATE'],
      'NgayHoanThanh' => ['type' => 'DATE', 'null' => true],
      'ChiPhi' => ['type' => 'DECIMAL', 'constraint' => '15,2', 'null' => true, 'default' => '0.00'],
      'TrangThai' => ['type' => 'ENUM', 'constraint' => ['cho_xu_ly', 'dang_xu_ly', 'hoan_thanh', 'da_huy'], 'default' => 'cho_xu_ly'],
      'KetQua' => ['type' => 'TEXT', 'null' => true],
      'NgayTao' => ['type' => 'TIMESTAMP', 'null' => true, 'default' => new RawSql('CURRENT_TIMESTAMP')],
    ]);

    $this->forge->addKey('MaBaoTri', true);

    $this->forge->addKey('MaTB');
    $this->forge->addKey('NguoiBaoHong');
    $this->forge->addKey('NguoiXuLy');
    $this->forge->addKey('TrangThai');

    $this->forge->addForeignKey('MaTB', 'thietbi', 'MaTB', 'RESTRICT', 'CASCADE');
    $this->forge->addForeignKey('NguoiBaoHong', 'users', 'MaTK', 'SET NULL', 'CASCADE');
    $this->forge->addForeignKey('NguoiXuLy', 'users', 'MaTK', 'SET NULL', 'CASCADE');

    $this->forge->createTable('lichsubaotri');
  }

  public function down()
  {
    $this->forge->dropTable('lichsubaotri');
  }
}
