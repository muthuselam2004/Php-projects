<?php
$host = 'localhost';
$username = 'root';
$password = '';
$dbname = 'ajaxdata';
$port = 3307;

$conn = new mysqli($host, $username, $password, $dbname, $port);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


if (isset($_GET['query'])) {
    $q = $conn->real_escape_string($_GET['query']);
    $sql = "SELECT * FROM users WHERE name LIKE '%$q%' OR email LIKE '%$q%' LIMIT 10";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<ul>";
        while ($row = $result->fetch_assoc()) {
            echo "<li><strong>{$row['name']}</strong> - {$row['email']}</li>";
        }
        echo "</ul>";
    } else {
        echo "<p>No results found</p>";
    }
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>AJAX Live Search</title>
    <style>
        body {
            font-family: Poppins, Arial;
            background: #f2f4f8;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding-top: 100px;
        }
        h2 { color: #007bff; }
        input {
            width: 300px;
            padding: 10px;
            font-size: 16px;
            border: 2px solid #007bff;
            border-radius: 5px;
            outline: none;
        }
        #results {
            margin-top: 15px;
            width: 320px;
            background: white;
            border-radius: 6px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
            text-align: left;
        }
        ul {
            list-style: none;
            margin: 0;
            padding: 10px;
        }
        li {
            padding: 8px;
            border-bottom: 1px solid #eee;
        }
        li:last-child { border-bottom: none; }
        li:hover {
            background: #f0f8ff;
            cursor: pointer;
        }
        p {
            color: #888;
            padding: 10px;
        }
    </style>
</head>
<body>
    <h2> AJAX Live Search</h2>
    <input type="text" id="searchBox" placeholder="Search users...">
    <div id="results"></div>

    <script>
        const searchBox = document.getElementById("searchBox");
        const results = document.getElementById("results");

        searchBox.addEventListener("keyup", function() {
            let query = this.value.trim();
            if (query === "") {
                results.innerHTML = "";
                return;
            }

            let xhr = new XMLHttpRequest();
            xhr.open("GET", "?query=" + encodeURIComponent(query), true);
            xhr.onload = function() {
                if (this.status === 200) {
                    results.innerHTML = this.responseText;
                }
            };
            xhr.send();
        });
    </script>
</body>
</html>
