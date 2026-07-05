<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddBuktiTerimaToSerahTerima extends Migration
{
    public function up()
    {
        $this->forge->addColumn('serah_terima', [
            'bukti_terima' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'default'    => null,
                'after'      => 'status_pengiriman',
                'comment'    => 'Path gambar bukti terima dari customer'
            ]
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('serah_terima', 'bukti_terima');
    }
}
