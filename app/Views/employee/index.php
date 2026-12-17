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
            <?php
            if(session()->getFlashdata('status')){
                echo "<h4>" .session()->getFlashdata('status')."</h4>";
            }
             ?>
            <div >
                <div class="header">
                    <h4>Employee Data
                        <a href="<?=base_url('employee-add') ?>">Add Employee</a>
                    </h4>
                </div>
                <div class="body">
                    <table border=1>
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>phone</th>
                                <th>Designation</th>
                                <th>Salary</th>
                                <th>Access_level</th>
                                <th>Status</th>
                                <th>Created_at</th>
                                <th>Action</th>
                            </tr>
                        </thead>                    
                        <tbody>
                            <?php foreach($employee as $row) : ?>
                            <tr>
                                <td><?=  $row['id']?></td>
                                <td><?=  $row['name']?></td>
                                <td><?=  $row['email']?></td>
                                <td><?=  $row['phone']?></td>
                                <td><?=  $row['designation']?></td>
                                <td><?=  $row['salary']?></td>
                                <td><?=  $row['access_level']?></td>
                                <td><?=  $row['status']?></td>
                                <td><?=  $row['created_at']?></td>
                                <td>
                                    <a href="<?= base_url('employee/edit/'.$row['id']) ?>">EDIT</a>

                                    <form action="<?= base_url('employee/delete/'.$row['id']) ?>" method="POST" >
                                        <input type="hidden" name="_method" value="DELETE"/>
                                        <button type="submit">DELETE</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>



