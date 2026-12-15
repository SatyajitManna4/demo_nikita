<?php namespace App\Controllers;
use App\Model\Employee;
class EmployeeController extends BaseController{
            public function index(){
                $employee=new Employee();
                $data['employee']=$employee->findAll();
                return view('employee/index',$data); 
            }

            public function insertData(){
                $employee=new Employee();
                $data=[
                    "name"=>"Nikita Pandit",
                    "email"=>"nikitapandit241@gmail.com",
                    "phone"=>"8284419234",
                    "designation"=>"Full Stack Developer",
                    "salary"=>9000.0,
                    "access__level"=>"Employee",
                    "status"=>"active",
                ];
                $employee->insert($data);
                return view();
            }
}
?>
<!-- here we create obj of Employee ,models contain non-static methods like findAll(), save(), or where()
$data['employee']=$employee->findAll();   here $data['employee'] employee is the key(by own)-->