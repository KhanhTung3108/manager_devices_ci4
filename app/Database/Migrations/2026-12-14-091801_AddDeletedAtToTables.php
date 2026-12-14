<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDeletedAtToTables extends Migration
{
	public function up()
	{
		$this->forge->addColumn('danhmuc', ['deleted_at' => ['type' => 'DATETIME', 'null' => true],]);

		$this->forge->addColumn('nhacungcap', ['deleted_at' => ['type' => 'DATETIME', 'null' => true],]);

		$this->forge->addColumn('nhanvien', ['deleted_at' => ['type' => 'DATETIME', 'null' => true],]);

		$this->forge->addColumn('thietbi', ['deleted_at' => ['type' => 'DATETIME', 'null' => true],]);
	}

	public function down()
	{
		$this->forge->dropColumn('danhmuc', 'deleted_at');
		$this->forge->dropColumn('nhacungcap', 'deleted_at');
		$this->forge->dropColumn('nhanvien', 'deleted_at');
		$this->forge->dropColumn('thietbi', 'deleted_at');
	}
}
