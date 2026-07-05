<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddStatusPengirimanToSerahTerima extends Migration
{
    public function up()
    {
        $this->forge->addColumn('serah_terima', [
            'status_pengiriman' => [
                'type'       => 'ENUM',
                'constraint' => ['menunggu', 'dalam_perjalanan', 'terima'],
                'null'       => true,
                'default'    => null,
                'after'      => 'status',
                'comment'    => 'Status pengiriman untuk metode diantar'
            ]
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('serah_terima', 'status_pengiriman');
    }
}
