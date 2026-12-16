<?php namespace App\Models;
use CodeIgniter\Model;
class EmployeeModel extends Model{
protected $table='employees';
protected $primaryKey='id';
protected $allowedFields=[
    'name',
    'email',
    'phone',
    'designation',
    'salary',
    'access_level',
    'status',
    'created_at'
];
}
?>


<!-- 
Model. Talks to the database.
In CodeIgniter 4, a Model is a PHP class that manages your database table and data logic.
It acts as the bridge between your Controller and your database, keeping all your SQL queries,
 data validation, and CRUD (Create, Read, Update, Delete) operations organized in one place. -->