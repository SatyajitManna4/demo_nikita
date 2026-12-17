<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Employee</title>
    <style>
        body {
            font-family:sans-serif;
            background-color: #f4f6f9;
            padding: 30px;
        }
        .container {
            max-width: 500px;
            margin: auto;
            background: #ffffff;
            padding: 20px;
            border-radius: 6px;
        }
        .header h4 {
            margin-top: 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #ddd;
            padding-bottom: 10px;
        }
        .header a {
            text-decoration: none;
            background: #dc3545;
            color: white;
            padding: 5px 12px;
            border-radius: 4px;
            font-size: 14px;
        }
        table {
            width: 100%;
        }
        td {
            padding: 8px 4px;
        }
        input[type="text"],
        input[type="email"],
        input[type="number"],
        select {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            background: #007bff;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 10px;
        }
        button:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h4>
            Add Employee 
            <a href="<?= base_url('employee') ?>">Back</a>
        </h4>
    </div>


    <div class="body">
        <div class="form">
            <form action="<?= base_url('employee_store') ?>" method="POST">
            <table>
                    <tr>
                        <td><label for="name">Name :</label></td>
                        <td>
                            <input type="text" name="name" id="name" placeholder="Enter Name" >
                            <?php if (session('name.email')): ?>
                    <div style="color: red;"><?= esc(session('name.email')) ?></div>
                     <?php endif; ?>
                    </td>
                </tr>
                    <tr>
                        <td><label for="email">Email :</label></td>
                        <td><input type="email" name="email" id="email" placeholder="Enter Email">
                    <?php if (session('errors.email')): ?>
              <div style="color: red;"><?= esc(session('errors.email')) ?></div>
               <?php endif; ?></td>
                    </tr>
                    <tr>
                        <td><label for="phone">Phone :</label></td>
                      <td><input type="number" name="phone" id="phone" placeholder="Enter Mobile Number">
                      <?php if (session('errors.phone')): ?>
                    <div style="color: red;"><?= esc(session('errors.phone')) ?></div>
                   <?php endif; ?>
                    </td>
                    </tr>
                    <tr>
                        <td><label for="designation">Designation :</label></td>
                        <td><input type="text" name="designation" id="designation" placeholder="Enter Designation">
                    <?php if (session('errors.designation')): ?>
                     <div style="color: red;"><?= esc(session('errors.designation')) ?></div>
                    <?php endif; ?></td>
                    </tr>
                    <tr>
                       <td><label for="salary">Salary :</label></td>
                        <td><input type="number" name="salary" id="salary" placeholder="Enter Salary">
                    <?php if (session('errors.salary')): ?>
                   <div style="color: red;"><?= esc(session('errors.salary')) ?></div>
                  <?php endif; ?></td>
                    </tr>
                    <tr>
                        <td><label for="role">Access Level :</label></td>
                        <td>
                            <select name="role" id="role">
                                <option value="ADMIN">Admin</option>
                                <option value="MANAGER">Manager</option>
                                <option value="EMPLOYEE">Employee</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td>Status :</td>
                        <td>
                            <input type="radio" name="status" id="active" value="active" checked>
                            <label for="active">Active</label>
                            
                            <input type="radio" name="status" id="inactive" value="inactive">
                            <label for="inactive">Inactive</label>
                        </td>
                    </tr>
                    <tr>
                        <td></td>
                        <td><button type="submit">Save Employee</button></td>
                    </tr>
                </table>
            </form>
        </div>
    </div>
</div>

</body>
</html>

