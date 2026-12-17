<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="container">
    <div>
        <div >
            <div >
                <div class="header">
                    <h4>Add Employee
                        <a href="<?=base_url('employee') ?>">Back</a>
                    </h4>
                </div>
                <div class="body">
                    <div>
                        <div>
                            <div class="form">
                                <form action="<?= base_url('employee_store')?>" method="POST"> 
                                    <table>  
                                        <tr>                    
                                    <td><label for="name">Name : </label></td>
                                    <td><input type="text" name="name" id="name" placeholder="Enter Name" required >
                                    </tr> 

                                    <tr>
                                    <td><label for="email">Email : </label></td>
                                    <td><input type="email" name="email" id="email" placeholder="Enter Email"></td>
                                    </tr> 

                                    <tr>
                                    <td><label for="phone">Phone : </label></td>
                                    <td><input type="number" name="phone" id="phone" placeholder="Enter Mobile Number"></td>
                                    </tr> 

                                    <tr>
                                    <td><label for="designation">Designation : </label></td>
                                    <td><input type="text" name="designation" id="designation" placeholder="Enter Designation"></td>
                                    </tr> 

                                    <tr>
                                    <td><label for="salary">Salary : </label></td>
                                    <td><input type="number" name="salary" id="salary" placeholder="Enter Salary"></td>
                                    </tr> 

                                    <tr>
                                    <td><label for="role">Access_level : </label></td>
                                    <td><select name="role" id="role">
                                        <option value="Admin">Admin</option>Admin
                                        <option value="Manager">Manager</option>Manager
                                        <option value="Employee">Employee</option>Employee
                                    </select></td>
                                    </tr>

                                    <tr>
                                    <td>Status : </td>
                                    <td>

                                    <input type="radio" name="status" id="active" >
                                    <label for="active">Active</label>
                                    
                                    <input type="radio" name="status" id="inactive" >
                                    <label for="inactive">Inactive</label>                            
                                    </td>
                                    </tr>
                                    <tr>
                                        <td><button type="submit">Save Employee</button></td>
                                    </tr>
                                </table> 
                            </form>
                            </div>
                        </div>
                    </div>
            </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
