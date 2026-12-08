<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddMenuCurrencyAndUserMenuLimit extends Migration
{
    public function up()
    {
        $duplicateOwners = $this->db->query(
            'SELECT userid FROM menus GROUP BY userid HAVING COUNT(*) > 1'
        )->getResultArray();

        if ($duplicateOwners !== []) {
            throw new \RuntimeException('Resolve users with multiple menus before applying the one-menu-per-user migration.');
        }

        $this->forge->addColumn('menus', [
            'menu_currency' => [
                'type'       => 'VARCHAR',
                'constraint' => 3,
                'default'    => 'INR',
            ],
        ]);
        $this->forge->addUniqueKey('userid', 'menus_userid_unique');
        $this->forge->processIndexes('menus');
    }

    public function down()
    {
        $this->forge->dropKey('menus', 'menus_userid_unique');
        $this->forge->dropColumn('menus', 'menu_currency');
    }
}