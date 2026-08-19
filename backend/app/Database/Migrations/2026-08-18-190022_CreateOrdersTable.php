<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateOrdersTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],

            'customer_id' => [
                'type'     => 'INT',
                'unsigned' => true,
            ],

            'customer_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
            ],

            'customer_phone' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
            ],

            'recipient_same_as_wa' => [
                'type'    => 'BOOLEAN',
                'default' => true,
            ],

            'recipient_phone' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'null'       => true,
            ],

            'delivery_type' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
            ],

            'address' => [
                'type'       => 'TEXT',
            ],

            'address_note' => [
                'type' => 'TEXT',
                'null' => true,
            ],

            'payment_method' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
            ],

            'status' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => 'PENDING',
            ],

            'total_amount' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
            ],

            'idempotency_key' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],

            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],

            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('customer_id');
        $this->forge->addKey('status');
        $this->forge->addUniqueKey('idempotency_key');

        $this->forge->addForeignKey(
            'customer_id',
            'customers',
            'id',
            'RESTRICT',
            'RESTRICT'
        );

        $this->forge->createTable('orders');
    }

    public function down()
    {
        $this->forge->dropTable('orders');
    }
}