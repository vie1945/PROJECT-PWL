<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBengkelTables extends Migration
{
    public function up()
    {
        // Tabel Users (1NF - tidak ada duplicate, 2NF - semua non-key tergantung primary key)
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'       => ['type' => 'VARCHAR', 'constraint' => 100],
            'email'      => ['type' => 'VARCHAR', 'constraint' => 100, 'unique' => true],
            'password'   => ['type' => 'VARCHAR', 'constraint' => 255],
            'role'       => ['type' => 'ENUM', 'constraint' => ['admin', 'mechanic', 'customer'], 'default' => 'customer'],
            'no_hp'      => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'alamat'     => ['type' => 'TEXT', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('users');

        // Tabel Categories (kategori layanan - misal: oli, ban, mesin, body, dll)
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 100],
            'description' => ['type' => 'TEXT', 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('categories');

        // Tabel Services (bergantung pada category - 3NF)
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'category_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 150],
            'price'       => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'description' => ['type' => 'TEXT', 'null' => true],
            'estimated_time' => ['type' => 'INT', 'constraint' => 11, 'null' => true, 'comment' => 'menit'],
            'is_active'   => ['type' => 'BOOLEAN', 'default' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('category_id', 'categories', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('services');

        // Tabel Vehicles (kendaraan customer)
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'plat_no'     => ['type' => 'VARCHAR', 'constraint' => 20],
            'merk'        => ['type' => 'VARCHAR', 'constraint' => 50],
            'tipe'        => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'tahun'       => ['type' => 'YEAR', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('vehicles');

        // Tabel Bookings (2NF - bergantung pada semua key, 3NF - tidak transitive dependency)
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'vehicle_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'service_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'mechanic_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'booking_date' => ['type' => 'DATE'],
            'booking_time' => ['type' => 'TIME'],
            'status'        => ['type' => 'ENUM', 'constraint' => ['pending', 'confirmed', 'process', 'done', 'cancelled'], 'default' => 'pending'],
            'complaint'     => ['type' => 'TEXT', 'null' => true],
            'diagnosis'    => ['type' => 'TEXT', 'null' => true],
            'total_price'   => ['type' => 'DECIMAL', 'constraint' => '10,2', 'null' => true],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('vehicle_id', 'vehicles', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('service_id', 'services', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('mechanic_id', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('bookings');

        // Tabel Reviews (untuk rating mekanik)
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'booking_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'rating'      => ['type' => 'TINYINT', 'constraint' => 1],
            'comment'    => ['type' => 'TEXT', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('booking_id', 'bookings', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('reviews');
    }

    public function down()
    {
        $this->forge->dropTable('reviews');
        $this->forge->dropTable('bookings');
        $this->forge->dropTable('vehicles');
        $this->forge->dropTable('services');
        $this->forge->dropTable('categories');
        $this->forge->dropTable('users');
    }
}