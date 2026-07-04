<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AlterOrderStatusToVarchar extends Migration
{
    public function up()
    {
        $fields = [
            'status' => [
                'name'       => 'status',
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'default'    => 'pending'
            ]
        ];
        $this->forge->modifyColumn('orders', $fields);
    }

    public function down()
    {
        // Revert to ENUM if needed, but VARCHAR is safe enough
        $fields = [
            'status' => [
                'name'       => 'status',
                'type'       => 'ENUM',
                'constraint' => ['pending', 'dibayar', 'diproses', 'selesai', 'dibatalkan'],
                'default'    => 'pending'
            ]
        ];
        $this->forge->modifyColumn('orders', $fields);
    }
}
