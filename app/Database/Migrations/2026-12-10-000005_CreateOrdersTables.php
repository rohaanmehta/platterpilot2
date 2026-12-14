<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateOrdersTables extends Migration
{
    public function up()
    {
        $ordersTable = $this->db->query("SHOW TABLES LIKE 'orders'")->getResultArray();
        if ($ordersTable === []) {
            $this->forge->addField([
                'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
                'menu_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
                'customer_id' => ['type' => 'VARCHAR', 'constraint' => 150],
                'customer_no' => ['type' => 'VARCHAR', 'constraint' => 20],
                'order_status' => ['type' => 'TINYINT', 'constraint' => 1, 'unsigned' => true, 'default' => 1],
                'created_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addPrimaryKey('id');
            $this->forge->addKey('menu_id');
            $this->forge->createTable('orders', true);
        } else {
            $columnRows = $this->db->query('SHOW COLUMNS FROM `orders`')->getResultArray();
            $columns = array_column($columnRows, 'Field');
            $customerColumn = null;
            foreach ($columnRows as $columnRow) {
                if (($columnRow['Field'] ?? '') === 'customer_id') {
                    $customerColumn = $columnRow;
                    break;
                }
            }
            if ($customerColumn !== null && stripos((string) ($customerColumn['Type'] ?? ''), 'varchar') === false) {
                $this->forge->modifyColumn('orders', [
                    'customer_id' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
                ]);
            }
            if (!in_array('customer_no', $columns, true)) {
                $this->forge->addColumn('orders', [
                    'customer_no' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true, 'after' => 'customer_id'],
                ]);
            }
            if (!in_array('customer_id', $columns, true)) {
                $this->forge->addColumn('orders', [
                    'customer_id' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
                ]);
            }
        }

        $ordersSubTable = $this->db->query("SHOW TABLES LIKE 'orders_sub'")->getResultArray();
        if ($ordersSubTable === []) {
            $this->forge->addField([
                'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
                'order_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
                'product_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
                'qty' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
                'price' => ['type' => 'DECIMAL', 'constraint' => '10,2'],
                'is_takeaway' => ['type' => 'TINYINT', 'constraint' => 1, 'unsigned' => true, 'default' => 0],
            ]);
            $this->forge->addPrimaryKey('id');
            $this->forge->addKey(['order_id', 'product_id']);
            $this->forge->createTable('orders_sub', true);
        } else {
            $subColumns = array_column($this->db->query('SHOW COLUMNS FROM `orders_sub`')->getResultArray(), 'Field');
            if (!in_array('is_takeaway', $subColumns, true)) {
                $this->forge->addColumn('orders_sub', [
                    'is_takeaway' => ['type' => 'TINYINT', 'constraint' => 1, 'unsigned' => true, 'default' => 0, 'after' => 'price'],
                ]);
            }
        }
    }

    public function down()
    {
        $this->forge->dropTable('orders_sub', true);
        $this->forge->dropTable('orders', true);
    }
}
