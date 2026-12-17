<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Data</title>
    <style>
        body {
             font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 20px;
        }
        .container {
            max-width: 1100px;
               margin: auto;
             background: white;
            padding: 20px;
            border-radius: 5px;
        }
        .status-msg {
            background-color: #d4edda;
              color: #155724;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 15px;
        }
        .header h4 {
            display: flex;
              justify-content: space-between;
            align-items: center;
            margin-top: 0;
        }
        table {
            width: 100%;
              border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
             border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #007bff;
            color: white;
        }
       
        a,button {
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 3px;
             font-size: 13px;
            cursor: pointer;
            border: none;
        }
        .header a {
            background-color: #007bff;
            color: white;
        }
        td a{
             background-color: #28a745;
            color: white;
            display: inline-block;
        }
      
        td button {
            background-color: #dc3545;
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <div>
      <div>
                <?php
                if(session()->getFlashdata('status')){
                    echo "<h4 class='status-msg'>" . session()->getFlashdata('status') . "</h4>";
                }
                ?>
                <div>
                    <div class="header">
                    <h4>Employee Data
                            <a href="<?= base_url('employee-add') ?>">Add Employee</a>
                        </h4>
                    </div>
                    <div class="body">
                        <table>
                            <thead>
                                <tr>
                                    <th>Id</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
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
                                    <td><?= $row['id'] ?></td>
                                    <td><?= $row['name'] ?></td>
                                    <td><?= $row['email'] ?></td>
                                    <td><?= $row['phone'] ?></td>
                                    <td><?= $row['designation'] ?></td>
                                    <td><?= $row['salary'] ?></td>
                                    <td><?= $row['access_level'] ?></td>
                                    <td><?= $row['status'] ?></td>
                                    <td><?= $row['created_at'] ?></td>
                                    <td>
                                        <a href="<?= base_url('employee/edit/'.$row['id']) ?>">EDIT</a> <br> <br>

                                        <form action="<?= base_url('employee/delete/'.$row['id']) ?>" method="POST" 
                                        onsubmit="return confirm('Are you sure you want to delete this employee?');">
                                        <?= csrf_field() ?>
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




