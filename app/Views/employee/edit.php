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
                    <h4>Edit Employee
                        <a href="<?=base_url('employee') ?>">Back</a>
                    </h4>
                </div>
                <div class="body">
                    <div>
                        <div>
                            <div class="form">
                                <form action="<?= base_url('employee/update/'.$employee['id']) ?>" method="POST"> 
                                    <input type="hidden" name="_method" value="PUT"/>
                                    <table>  
                                        <tr>                    
                                    <td><label for="name">Name : </label></td>
                                    <td><input type="text" name="name" id="name" value="<?= $employee['name'] ?>" placeholder="Enter Name">
                                    </tr> 

                                    <tr>
                                    <td><label for="email">Email : </label></td>
                                    <td><input type="email" name="email" id="email" value="<?= $employee['email'] ?>" placeholder="Enter Email"></td>
                                    </tr> 

                                    <tr>
                                    <td><label for="phone">Phone : </label></td>
                                    <td><input type="number" name="phone" id="phone" value="<?= $employee['phone'] ?>" placeholder="Enter Mobile Number"></td>
                                    </tr> 

                                    <tr>
                                    <td><label for="designation">Designation : </label></td>
                                    <td><input type="text" name="designation" id="designation" value="<?= $employee['designation'] ?>"  placeholder="Enter Designation"></td>
                                    </tr> 

                                    <tr>
                                    <td><label for="salary">Salary : </label></td>
                                    <td><input type="number" name="salary" id="salary" value="<?= $employee['salary'] ?>" placeholder="Enter Salary"></td>
                                    </tr> 

                                    <tr>
                                    <td><label for="role">Access_level : </label></td>
                                    <td><select name="role" id="role">
                                        <option value="ADMIN" <?= ($employee['access_level']=='ADMIN')?'selected' : '' ?> >Admin</option>Admin
                                        <option value="MANAGER"  <?= ($employee['access_level']=='MANAGER') ? 'selected' : '' ?>>Manager</option>Manager
                                        <option value="EMPLOYEE" <?= ($employee['access_level']=='EMPLOYEE')?'selected' : '' ?> >Employee</option>Employee
                                    </select></td>
                                    </tr>

                                    <tr>
                                    <td>Status : </td>
                                    <td>

                                    <input type="radio" name="status" value="active" <?= ($employee['status']=='active')?'checked' : ''?> id="active" >
                                    <label for="active"  >Active</label>
                                    
                                    <input type="radio" name="status" id="inactive" value="inactive" <?=($employee['status']=='inactive')?'checked' : '' ?> >
                                    <label for="inactive"  >Inactive</label>                            
                                    </td>
                                    </tr>
                                    <tr>
                                        <td><button type="submit">Update Employee</button></td>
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
