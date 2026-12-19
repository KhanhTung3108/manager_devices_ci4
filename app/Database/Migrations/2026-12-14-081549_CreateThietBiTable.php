<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class CreateThietBiTable extends Migration
{
  public function up()
  {
    $this->forge->addField([
      'MaTB' => ['type' => 'INT', 'auto_increment' => true],
      'MaDanhMuc' => ['type' => 'INT'],
      'MaNCC' => ['type' => 'INT', 'null' => true],
      'MaTaiSan' => ['type' => 'VARCHAR', 'constraint' => 50],
      'TenThietBi' => ['type' => 'VARCHAR', 'constraint' => 150],
      'ThuongHieu' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
      'Model' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
      'SoSerial' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
      'NgayMua' => ['type' => 'DATE', 'null' => true],
      'GiaMua' => ['type' => 'DECIMAL', 'constraint' => '15,2', 'null' => true],
      'HanBaoHanh' => ['type' => 'DATE', 'null' => true],
      'HinhAnh' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
      'MoTa' => ['type' => 'TEXT', 'null' => true],
      'TrangThai' => [
        'type' => 'ENUM',
        'constraint' => ['co_san', 'bao_tri'],
        'default' => 'co_san'
      ],
      'NgayTao' => ['type' => 'TIMESTAMP', 'null' => true, 'default' => new RawSql('CURRENT_TIMESTAMP')],
    ]);

    $this->forge->addKey('MaTB', true);
    $this->forge->addUniqueKey('MaTaiSan');
    $this->forge->addUniqueKey('SoSerial');

    $this->forge->addKey('MaDanhMuc');
    $this->forge->addKey('MaNCC');
    $this->forge->addKey('TrangThai');
    $this->forge->addKey('TenThietBi');

    $this->forge->addForeignKey('MaDanhMuc', 'danhmuc', 'MaDanhMuc', 'RESTRICT', 'CASCADE');
    $this->forge->addForeignKey('MaNCC', 'nhacungcap', 'MaNCC', 'SET NULL', 'CASCADE');

    $this->forge->createTable('thietbi');
  }

  public function down()
  {
    $this->forge->dropTable('thietbi');
  }
}
