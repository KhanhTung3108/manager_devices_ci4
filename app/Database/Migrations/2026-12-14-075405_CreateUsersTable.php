<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class CreateUsersTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'MaTK' => ['type' => 'INT', 'auto_increment' => true],
            'UserName' => ['type' => 'VARCHAR', 'constraint' => 50],
            'PassWord' => ['type' => 'VARCHAR', 'constraint' => 255],
            'Role' => ['type' => 'ENUM', 'constraint' => ['admin', 'employee'], 'default' => 'employee'],
            'IsSuperAdmin' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'Status' => ['type' => 'ENUM', 'constraint' => ['active', 'inactive'], 'default' => 'active'],
            'NgayTao' => ['type' => 'TIMESTAMP', 'null' => true, 'default' => new RawSql('CURRENT_TIMESTAMP'),],
        ]);
        $this->forge->addKey('MaTK', true);
        $this->forge->addUniqueKey('UserName');
        $this->forge->createTable('users');
    }

    public function down()
    {
        $this->forge->dropTable('users');
    }
}
