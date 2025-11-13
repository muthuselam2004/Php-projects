<?php
$host = 'localhost';
$username = 'root';
$password = '';
$dbname = 'studentsdata';
$port = 3307;

$conn = new mysqli($host, $username, $password, $dbname, $port);
if ($conn->connect_error) {
    die('Connection Failed: ' . $conn->connect_error);
}

$message = '';
$editdata = ['id'=>'','name'=>'','subject'=>'','marks'=>''];


if (isset($_POST['save'])) {
    $name = $_POST['name'];
    $subject = $_POST['subject'];
    $marks = $_POST['marks'];
    $id = $_POST['id'];

    if (!empty($name) && !empty($subject) && !empty($marks)) {
        if ($id) {
            $sql = "UPDATE students SET name='$name', subject='$subject', marks='$marks' WHERE id=$id";
            if ($conn->query($sql)) {
                $message = " Record updated successfully!";
            } else {
                $message = " Update failed: " . $conn->error;
            }
        } else {
            $sql = "INSERT INTO students (name, subject, marks) VALUES ('$name', '$subject', '$marks')";
            if ($conn->query($sql)) {
                $message = " Record added successfully!";
            } else {
                $message = " Insert failed: " . $conn->error;
            }
        }
    } else {
        $message = " Please fill all the fields.";
    }
}


if (isset($_GET["delete"])) {
    $id = $_GET["delete"];
    $conn->query("DELETE FROM students WHERE id = $id");
    header("Location: " . strtok($_SERVER["REQUEST_URI"], '?'));
    exit();
}

if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $result = $conn->query("SELECT * FROM students WHERE id = $id");
    $editdata = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Marks Management</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial;
            padding: 40px;
            background: #f4f6f8;
        }
        h2 { text-align: center; color: #333; }
        form {
            background: white;
            width: 350px;
            margin: 20px auto;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        label { font-weight: bold; display: block; margin-bottom: 6px; }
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
            font-size: 16px;
        }
        button:hover { background: #0056b3; }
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
        th { background: #007bff; color: white; text-transform: uppercase; }
        tr:nth-child(even) { background: #f9f9f9; }
        .message { text-align: center; font-weight: bold; color: green; }
        .edit-btn { background-color: #28a745; color: white; border: none; padding: 6px 10px; border-radius: 5px; }
        .delete-btn { background-color: #dc3545; color: white; border: none; padding: 6px 10px; border-radius: 5px; }
    </style>
</head>
<body>
    <h2>Student Marks Management</h2>

    <?php if ($message): ?>
        <p class="message"><?= $message ?></p>
    <?php endif; ?>

    <form method="POST">
        <input type="hidden" name="id" value="<?= $editdata['id'] ?>">
        <label>Name</label>
        <input type="text" name="name" value="<?= $editdata['name'] ?>" required>

        <label>Subject</label>
        <input type="text" name="subject" value="<?= $editdata['subject'] ?>" required>

        <label>Marks</label>
        <input type="number" name="marks" value="<?= $editdata['marks'] ?>" required>

        <button type="submit" name="save"><?= $editdata['id'] ? 'Update' : 'Save' ?> Student</button>
    </form>

    <table>
        <tr>
            <th>ID</th><th>Name</th><th>Subject</th><th>Marks</th><th>Actions</th>
        </tr>
        <?php
        $result = $conn->query("SELECT * FROM students ORDER BY id DESC");
        $total = 0;
        $count = 0;

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['name']}</td>
                        <td>{$row['subject']}</td>
                        <td>{$row['marks']}</td>
                        <td>
                            <a href='?edit={$row['id']}'><button class='edit-btn'>Edit</button></a>
                            <a href='?delete={$row['id']}' onclick=\"return confirm('Are you sure?')\"><button class='delete-btn'>Delete</button></a>
                        </td>
                      </tr>";
                $total += $row['marks'];
                $count++;
            }
            $average = $count ? round($total / $count, 2) : 0;
            echo "<tr><td colspan='5'><strong>Average Marks: $average</strong></td></tr>";
        } else {
            echo "<tr><td colspan='5'>No records found</td></tr>";
        }
        ?>
    </table>
</body>
</html>
