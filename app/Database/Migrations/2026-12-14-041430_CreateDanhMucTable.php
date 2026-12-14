<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class CreateDanhMucTable extends Migration
{
	public function up()
	{
		$this->forge->addField([
			'MaDanhMuc' => ['type' => 'INT', 'auto_increment' => true],
			'TenDanhMuc' => ['type' => 'VARCHAR', 'constraint' => 100, 'unique' => true],
			'MoTa' => ['type' => 'TEXT', 'null' => true],
			'NgayTao' => ['type' => 'TIMESTAMP', 'null' => true, 'default' => new RawSql('CURRENT_TIMESTAMP'),],
		]);
		$this->forge->addKey('MaDanhMuc', true);
		$this->forge->createTable('danhmuc');
	}

	public function down()
	{
		$this->forge->dropTable('danhmuc');
	}
}
