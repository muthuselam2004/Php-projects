<?php

$host = 'localhost';
$username = 'root';
$password = '';
$dbname = 'adddatabase';
$port = 3307;

$conn = new mysqli($host, $username, $password, $dbname, $port);

if ($conn->connect_error) {
    die(" Connection Failed: " . $conn->connect_error);
}

$message = "";


if (isset($_POST['save'])) {
    $id     = $_POST['id'];
    $name   = $_POST['name'];
    $email  = $_POST['email'];
    $mobile = $_POST['mobile'];

    if (!empty($name) && !empty($email) && !empty($mobile)) {
        if (!empty($id)) {
            
            $sql = "UPDATE users SET name='$name', email='$email', mobile='$mobile' WHERE id=$id";
            $conn->query($sql);
            $message = "<p class='success'> User Updated Successfully</p>";
        } else {
          
            $sql = "INSERT INTO users (name, email, mobile) VALUES ('$name', '$email', '$mobile')";
            $conn->query($sql);
            $message = "<p class='success'> User Added Successfully</p>";
        }
    } else {
        $message = "<p class='error'> Please fill all fields</p>";
    }
}


if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM users WHERE id=$id");
    header("Location: usermanagement.php");
    exit();
}

$editData = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $result = $conn->query("SELECT * FROM users WHERE id=$id");
    $editData = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Management</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial;
            background-color: #f4f6f8;
            padding: 40px;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        form {
            background: white;
            width: 350px;
            margin: 20px auto;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        label {
            font-weight: bold;
            display: block;
            margin-bottom: 6px;
        }
        input {
            width: 100%;
            padding: 8px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            background: #007bff;
            color: white;
            border: none;
            padding: 10px;
            width: 100%;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background: #0056b3;
        }
        table {
            width: 90%;
            margin: 40px auto;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        th, td {
            border: 1px solid #eee;
            padding: 12px;
            text-align: center;
        }
        th {
            background: #007bff;
            color: white;
        }
        a {
            text-decoration: none;
            padding: 6px 10px;
            border-radius: 5px;
            color: white;
        }
        .edit { background: #28a745; }
        .delete { background: #dc3545; }
        .success { color: green; text-align: center; }
        .error { color: red; text-align: center; }
    </style>
</head>
<body>

    <h2>👤 User Management</h2>
    <?= $message ?>

    <form method="POST">
        <input type="hidden" name="id" value="<?= $editData['id'] ?? '' ?>">

        <label>Name</label>
        <input type="text" name="name" value="<?= $editData['name'] ?? '' ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?= $editData['email'] ?? '' ?>" required>

        <label>Mobile</label>
        <input type="text" name="mobile" value="<?= $editData['mobile'] ?? '' ?>" required>

        <button type="submit" name="save">
            <?= isset($editData) ? 'Update User' : 'Add User' ?>
        </button>
    </form>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Mobile</th>
            <th>Actions</th>
        </tr>

        <?php
        $result = $conn->query("SELECT * FROM users ORDER BY id DESC");
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['name']}</td>
                        <td>{$row['email']}</td>
                        <td>{$row['mobile']}</td>
                        <td>
                            <a href='?edit={$row['id']}' class='edit'>Edit</a>
                            <a href='?delete={$row['id']}' class='delete' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No Users Found</td></tr>";
        }
        ?>
    </table>
</body>
</html>
