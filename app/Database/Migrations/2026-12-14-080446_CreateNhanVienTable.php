<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class CreateNhanVienTable extends Migration
{
	public function up()
	{
		$this->forge->addField([
			'MaNV' => ['type' => 'INT', 'auto_increment' => true,],
			'MaTK' => ['type' => 'INT', 'null' => true,],
			'MaNhanSu' => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true,],
			'HoTen' => ['type' => 'VARCHAR', 'constraint' => 100,],
			'Email' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true,],
			'SDT' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true,],
			'ChucVu' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true,],
			'Status' => ['type' => 'ENUM', 'constraint' => ['dang_lam', 'da_nghi'], 'default' => 'dang_lam',],
			'NgayTao' => ['type' => 'TIMESTAMP', 'null' => true, 'default' => new RawSql('CURRENT_TIMESTAMP'),],
		]);

		$this->forge->addKey('MaNV', true);
		$this->forge->addUniqueKey('MaTK');
		$this->forge->addUniqueKey('MaNhanSu');

		$this->forge->addForeignKey('MaTK', 'users', 'MaTK', 'SET NULL', 'CASCADE');

		$this->forge->createTable('nhanvien');
	}

	public function down()
	{
		$this->forge->dropTable('nhanvien');
	}
}
