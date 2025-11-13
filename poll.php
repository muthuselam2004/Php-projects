<?php
$host = 'localhost';
$username = 'root';
$password = '';
$dbname = 'ajaxpoll';
$port = 3307;

$conn = new mysqli($host, $username, $password, $dbname, $port);
if ($conn->connect_error) {
    die('Connection Failed: ' . $conn->connect_error);
}


if (isset($_POST['vote'])) {
    $id = $_POST['vote'];
    $conn->query("UPDATE ajpoll SET votes = votes + 1 WHERE id = '$id'");
    echo "Vote Submitted!";
    exit();
}


if (isset($_GET['fetch'])) {
    $result = $conn->query("SELECT * FROM ajpoll");
    echo "<ul style='list-style:none;padding:0;text-align:center;'>";
    while ($row = $result->fetch_assoc()) {
        echo "<li><b>{$row['optionname']}</b> - {$row['votes']} votes</li>";
    }
    echo "</ul>";
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>AJAX Poll</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            padding-top: 50px;
            background: #f4f6f8;
        }
        h2 { color: #007bff; }
        button {
            background: #28a745;
            color: white;
            border: none;
            padding: 10px 20px;
            margin: 10px;
            border-radius: 6px;
            cursor: pointer;
        }
        button:hover { background: #218838; }
        #msg {
            color: green;
            font-weight: bold;
            margin-top: 10px;
        }
    </style>
    <script>
        function vote(id) {
            let xhr = new XMLHttpRequest();
            xhr.open("POST", "", true);
            xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
            xhr.onload = function() {
                document.getElementById("msg").innerText = this.responseText;
                loadResults();
            };
            xhr.send("vote=" + id);
        }

        function loadResults() {
            let xhr = new XMLHttpRequest();
            xhr.open("GET", "?fetch=1", true);
            xhr.onload = function() {
                document.getElementById("results").innerHTML = this.responseText;
            };
            xhr.send();
        }
    </script>
</head>
<body onload="loadResults()">
    <h2>AJAX Poll</h2>
    <button onclick="vote(1)">YES</button>
    <button onclick="vote(2)">NO</button>
    <p id="msg"></p>
    <div id="results"></div>
</body>
</html>
