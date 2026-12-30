<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddTrangThaiTruocBaoTriToLichSuBaoTri extends Migration
{
    public function up()
    {
        $this->forge->addColumn('lichsubaotri', [
            'TrangThaiTruocBaoTri' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => true,
                'after'      => 'TrangThai',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn(
            'lichsubaotri',
            'TrangThaiTruocBaoTri'
        );
    }
}
