<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateOrderItemsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],

            'order_id' => [
                'type'     => 'INT',
                'unsigned' => true,
            ],

            'menu_id' => [
                'type'     => 'INT',
                'unsigned' => true,
            ],

            'variant_id' => [
                'type'     => 'INT',
                'unsigned' => true,
                'null'     => true,
            ],

            'menu_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
            ],

            'variant_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'null'       => true,
            ],

            'price' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
            ],

            'quantity' => [
                'type'       => 'INT',
                'unsigned'   => true,
            ],

            'subtotal' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
            ],

            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('order_id');
        $this->forge->addKey('menu_id');
        $this->forge->addKey('variant_id');

        $this->forge->addForeignKey(
            'order_id',
            'orders',
            'id',
            'CASCADE',
            'RESTRICT'
        );

        $this->forge->addForeignKey(
            'menu_id',
            'menus',
            'id',
            'RESTRICT',
            'RESTRICT'
        );

        $this->forge->addForeignKey(
            'variant_id',
            'variants',
            'id',
            'RESTRICT',
            'RESTRICT'
        );

        $this->forge->createTable('order_items');
    }

    public function down()
    {
        $this->forge->dropTable('order_items');
    }
}