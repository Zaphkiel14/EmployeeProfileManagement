<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class EmployeeTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'employee_id' => [
                'type' => 'MEDIUMINT',
                'constraint' => 8,
                'unsigned' => true,
                'auto_increment' => true
            ],
            'employee_name' => [
                'type' => 'VARCHAR',
                'constraint' => 100
            ],
            'position' => [
                'type' => 'VARCHAR',
                'constraint' => 100
            ],
            'division_unit' => [
                'type' => 'VARCHAR',
                'constraint' => 100
            ],
            'email_address' => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            'contact_number' => [
                'type' => 'VARCHAR',
                'constraint' => 20
            ],
            'date_hired' => [
                'type' => 'DATE',
                'null' => true
            ],
            'employee_picture' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true
            ],
            'deleted_at' => [
                'type' => 'DATETIME',
                'null' => true
            ]

        ]);

        $this->forge->addKey('employee_id', true);
        $this->forge->createTable('employees');
    }
    public function down()
    {
        $this->forge->dropTable('employees');
    }
}