<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSpkTables extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'username' => ['type' => 'VARCHAR', 'constraint' => 100],
            'password' => ['type' => 'VARCHAR', 'constraint' => 255],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('users');

        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nama' => ['type' => 'VARCHAR', 'constraint' => 150],
            'alamat' => ['type' => 'TEXT'],
            'fasilitas' => ['type' => 'TEXT'],
            'harga' => ['type' => 'DOUBLE'],
            'rating' => ['type' => 'DOUBLE'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('cafe');

        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nama_kriteria' => ['type' => 'VARCHAR', 'constraint' => 150],
            'tipe' => ['type' => 'ENUM', 'constraint' => ['benefit', 'cost']],
            'prioritas_roc' => ['type' => 'INT', 'constraint' => 11],
            'bobot' => ['type' => 'DOUBLE', 'default' => 0],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('kriteria');

        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'cafe_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'kriteria_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'nilai' => ['type' => 'DOUBLE'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('cafe_id', 'cafe', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('kriteria_id', 'kriteria', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('penilaian');

        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'cafe_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'nilai_akhir' => ['type' => 'DOUBLE'],
            'ranking' => ['type' => 'INT', 'constraint' => 11],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('cafe_id', 'cafe', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('hasil');
    }

    public function down()
    {
        $this->forge->dropTable('hasil', true);
        $this->forge->dropTable('penilaian', true);
        $this->forge->dropTable('kriteria', true);
        $this->forge->dropTable('cafe', true);
        $this->forge->dropTable('users', true);
    }
}
