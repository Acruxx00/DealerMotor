<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddAddressFieldsToUsers extends Migration
{
    public function up()
    {
        // Add missing address fields to users table
        $fields = [
            'kelurahan' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
                'after'      => 'alamat',
            ],
            'kecamatan' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
                'after'      => 'kelurahan',
            ],
            'kabupaten' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
                'after'      => 'kecamatan',
            ],
            'provinsi' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
                'after'      => 'kabupaten',
            ],
            'kode_pos' => [
                'type'       => 'VARCHAR',
                'constraint' => 10,
                'null'       => true,
                'after'      => 'provinsi',
            ],
            'nama_penerima' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
                'after'      => 'nama_lengkap',
            ],
        ];

        $this->forge->addColumn('users', $fields);
    }

    public function down()
    {
        // Remove the added columns
        $this->forge->dropColumn('users', ['kelurahan', 'kecamatan', 'kabupaten', 'provinsi', 'kode_pos', 'nama_penerima']);
    }
}
