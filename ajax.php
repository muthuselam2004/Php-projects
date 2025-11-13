<?php

$host = 'localhost';
$username = 'root';
$password = '';
$dbname = 'ajaxdatabase';
$port = 3307;


$conn = new mysqli($host, $username, $password, $dbname ,$port);
if ($conn->connect_error) {
    die('Connection Failed:'. $conn->connect_error);
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM users WHERE id = $id");
    exit("User deleted successfully");
}


if (isset($_GET['fetch'])) {
    $result = $conn->query("SELECT * FROM users");
    if ($result->num_rows > 0) {
        echo "<table>
                <tr><th>ID</th><th>Name</th><th>Email</th><th>Action</th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['name']}</td>
                    <td>{$row['email']}</td>
                    <td><button onclick='deleteUser({$row['id']})'>Delete</button></td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No users found.</p>";
    }
    exit();
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Php examples</title>
    <style>
        body { font-family: Arial; text-align: center; margin-top: 40px; }
        table { border-collapse: collapse; width: 60%; margin: auto; }
        th, td { border: 1px solid #ccc; padding: 10px; }
        th { background: #007bff; color: white; }
        button {
            background: #dc3545; color: white; border: none;
            padding: 6px 10px; border-radius: 5px; cursor: pointer;
        }
        button:hover { background: #b30000; }
        #message { color: green; margin-bottom: 20px; }
    </style>
</head>
<body>

<h2>PHP + AJAX </h2>
<p id="message"></p>
<div id="userTable">Loading data...</div>

<script>

function loadData() {
    let xhr = new XMLHttpRequest();
    xhr.open("GET", "?fetch=1", true);
    xhr.onload = function() {
        if (this.status == 200) {
            document.getElementById("userTable").innerHTML = this.responseText;
        }
    }
    xhr.send();
}


function deleteUser(id) {
    if (confirm("Are you sure you want to delete this user?")) {
        let xhr = new XMLHttpRequest();
        xhr.open("GET", "?delete=" + id, true);
        xhr.onload = function() {
            if (this.status == 200) {
                document.getElementById("message").innerText = this.responseText;
                loadData(); 
            }
        }
        xhr.send();
    }
}


loadData();
</script>

</body>
</html>