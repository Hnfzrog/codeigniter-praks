<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddEmailToUsers extends Migration
{
    public function up()
    {
        $this->forge->addColumn('users', [
            'email' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'null'       => false,
                'after'      => 'username',
            ],
        ]);

        $this->forge->addKey('email', false, true);
    }

    public function down()
    {
        $this->forge->dropKey('users', 'email', true);
        $this->forge->dropColumn('users', 'email');
    }
}
