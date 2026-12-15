<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCreatedAtToCallWaiter extends Migration
{
    public function up()
    {
        $tableExists = $this->db->query("SHOW TABLES LIKE 'call_waiter'")->getResultArray() !== [];
        if (!$tableExists) {
            return;
        }

        $columnExists = $this->db->query("SHOW COLUMNS FROM `call_waiter` LIKE 'created_at'")->getResultArray() !== [];
        if (!$columnExists) {
            $this->forge->addColumn('call_waiter', [
                'created_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
        }
    }

    public function down()
    {
    }
}