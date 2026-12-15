<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class CreateUsersTable extends Migration{
   public function up(){ 
    $this->forge->addField([
        'id'=>[
            'type'=>'INT',
            'unsigned'=>true,
             'auto_increment'=>true
        ],
        'name'=>[
            'type'=>'VARCHAR',
            'null'=>false,
            'constraint'=>100
        ],
        'email'=>[
            'type'=>'VARCHAR',
            'null'=>false,
            'constraint'=>150
        ],
        'phone'=>[
            'type'=>'VARCHAR',
            'null'=>false,
            'constraint'=>20
        ],
        'designation'=>[
            'type'=>'VARCHAR',
            'null'=>false,
            'constraint'=>100
        ],
        'salary'=>[
            'type'=>'DECIMAL',
            'null'=>false,
            'constraint'=>'10,2'
        ],
        'access_level'=>[
            'type'=>'ENUM',
            'null'=>false,
            'constraint'=>['ADMIN','MANAGER','EMPLOYEE']
        ],
        'status'=>[
            'type'=>'ENUM',
            'default'=>'active',
            'constraint'=>['active','inactive']
        ],
        'created_at'=>[
            'type'=>'TIMESTAMP',
            'default'=>new RawSql('CURRENT_TIMESTAMP'),
        ]

    ]);
    $this->forge->addKey('id',true);
    $this->forge->addUniqueKey('email');
    $this->forge->createTable('employees');
}
public function down(){
    $this->forge->dropTable('employees');
}

}
//$this- it is database Object
//forge gives methods from which we can perform database Operations.
//we use down() bcz we can rollback if there will be mistake. 
