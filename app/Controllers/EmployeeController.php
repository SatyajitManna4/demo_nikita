<?php namespace App\Controllers;
use App\Models\EmployeeModel;
class EmployeeController extends BaseController{
            public function index(){
                $employee=new EmployeeModel();
                $data['employee']=$employee->findAll();
                return view('employee/index',$data); 
            }

            public function create(){
                // $employee=new EmployeeModel();
                // $data=[
                //     "name"=>"Nipun Pandit",
                //     "email"=>"np241@gmail.com",
                //     "phone"=>"8284419234",
                //     "designation"=>"Full Stack Developer",
                //     "salary"=>9000.0,
                //     "access_level"=>"Employee",
                //     "status"=>"active",
                // ];
                // $employee->insert($data);
                return view('employee/create');
            }
            public function store(){
                $employee=new EmployeeModel();
                $data=[
                    'name'=>$this->request->getPost('name'),
                    'email'=>$this->request->getPost('email'),
                    'phone'=>$this->request->getPost('phone'),
                    'designation'=>$this->request->getPost('designation'),
                    'salary'=>$this->request->getPost('salary'),
                    'access_level'=>$this->request->getPost('role'),
                    'status'=>$this->request->getPost('status'),  
                ];
                $employee->save($data);
                echo "insert data";
                // return redirect()->to(base_url('employee'))->with('status','Employee Added Successfully');
            }
}
?>
<!-- here we create obj of Employee ,models contain non-static methods like findAll(), save(), or where()
$data['employee']=$employee->findAll();   here $data['employee'] employee is the key(by own)-->