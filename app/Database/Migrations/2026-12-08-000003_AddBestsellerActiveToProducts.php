<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddBestsellerActiveToProducts extends Migration
{
    public function up()
    {
        $this->forge->addColumn('products', [
            'bestseller_active' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 0,
            ],
        ]);

        $this->db->query('UPDATE products SET bestseller_active = CASE WHEN best_seller = 1 THEN 1 ELSE 0 END');
    }

    public function down()
    {
        $this->forge->dropColumn('products', 'bestseller_active');
    }
}