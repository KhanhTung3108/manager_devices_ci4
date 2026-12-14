<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class CreateNhaCungCapTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'MaNCC' => ['type' => 'INT', 'auto_increment' => true],
            'TenNCC' => ['type' => 'VARCHAR', 'constraint' => 150],
            'SDT' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'Email' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'DiaChi' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'MoTa' => ['type' => 'TEXT', 'null' => true],
            'NgayTao' => ['type' => 'TIMESTAMP', 'null' => true, 'default' => new RawSql('CURRENT_TIMESTAMP'),],
        ]);
        $this->forge->addKey('MaNCC', true);
        $this->forge->createTable('nhacungcap');
    }

    public function down()
    {
        $this->forge->dropTable('nhacungcap');
    }
}
