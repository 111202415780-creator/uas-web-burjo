<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTransaksi extends Migration
{
    public function up()
    {
        $this->forge->addField([

            'id_transaksi' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true
            ],

            'no_nota' => [
                'type' => 'VARCHAR',
                'constraint' => 30
            ],

            'nama' => [
                'type' => 'VARCHAR',
                'constraint' => 100
            ],

            'meja' => [
                'type' => 'VARCHAR',
                'constraint' => 20
            ],

            'total' => [
                'type' => 'INT',
                'constraint' => 11
            ],

            'tanggal' => [
                'type' => 'DATETIME'
            ]

        ]);

        $this->forge->addKey('id_transaksi', true);

        $this->forge->createTable('transaksi');
    }

    public function down()
    {
        $this->forge->dropTable('transaksi');
    }
}