<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class MoveBestsellerActiveToMenus extends Migration
{
    public function up()
    {
        $menuHasBestsellerField = $this->columnExists('menus', 'bestseller_active');
        $productHasBestsellerField = $this->columnExists('products', 'bestseller_active');

        if (!$menuHasBestsellerField) {
            $this->forge->addColumn('menus', [
                'bestseller_active' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 0,
                ],
            ]);

            if ($productHasBestsellerField) {
                $this->db->query(
                    'UPDATE menus m SET m.bestseller_active = CASE WHEN EXISTS '
                    . '(SELECT 1 FROM products p WHERE p.menu_id = m.id AND (p.bestseller_active = 1 OR p.best_seller = 1)) '
                    . 'THEN 1 ELSE 0 END'
                );
            } else {
                $this->db->query(
                    'UPDATE menus m SET m.bestseller_active = CASE WHEN EXISTS '
                    . '(SELECT 1 FROM products p WHERE p.menu_id = m.id AND p.best_seller = 1) '
                    . 'THEN 1 ELSE 0 END'
                );
            }
        }

        if ($productHasBestsellerField) {
            $this->forge->dropColumn('products', 'bestseller_active');
        }
    }

    public function down()
    {
        if (!$this->columnExists('products', 'bestseller_active')) {
            $this->forge->addColumn('products', [
                'bestseller_active' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 0,
                ],
            ]);
        }

        if ($this->columnExists('menus', 'bestseller_active')) {
            $this->db->query(
                'UPDATE products p JOIN menus m ON m.id = p.menu_id '
                . 'SET p.bestseller_active = CASE WHEN m.bestseller_active = 1 AND p.best_seller = 1 THEN 1 ELSE 0 END'
            );
            $this->forge->dropColumn('menus', 'bestseller_active');
        }
    }

    private function columnExists(string $table, string $column): bool
    {
        return $this->db->query('SHOW COLUMNS FROM `' . $table . '` LIKE ?', [$column])->getRowArray() !== null;
    }
}