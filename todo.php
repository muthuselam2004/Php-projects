<?php
$host = 'localhost';
$username = 'root';
$password = '';
$dbname = 'ajaxdata';
$port = 3307;

$conn = new mysqli($host, $username, $password, $dbname, $port);
if ($conn->connect_error) {
    die('Connection Failed: ' . $conn->connect_error);
}

if (isset($_POST['task'])) {
    $task = trim($_POST['task']);
    if ($task !== "") {
        $conn->query("INSERT INTO tasks (task_name) VALUES ('$task')");
        echo json_encode(['status' => 'success', 'message' => 'Task Added']);
    }
    exit();
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM tasks WHERE id = '$id'");
    echo json_encode(['status' => 'deleted', 'message' => 'Task Deleted']);
    exit();
}

if (isset($_GET['fetch'])) {
    $result = $conn->query("SELECT * FROM tasks ORDER BY id DESC");
    $tasks = [];
    while ($row = $result->fetch_assoc()) {
        $tasks[] = $row;
    }
    echo json_encode($tasks);
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Modern To-Do App</title>
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #74ABE2, #5563DE);
        color: #333;
        text-align: center;
        margin: 0;
        padding: 50px;
    }
    .todo-container {
        background: #fff;
        width: 400px;
        margin: auto;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        padding: 20px 25px;
    }
    h2 {
        color: #4A4DE7;
        margin-bottom: 20px;
    }
    #taskForm {
        display: flex;
        justify-content: center;
        gap: 10px;
    }
    #taskForm input {
        flex: 1;
        padding: 10px;
        border: 2px solid #ccc;
        border-radius: 8px;
        outline: none;
        transition: 0.3s;
    }
    #taskForm input:focus {
        border-color: #4A4DE7;
    }
    #taskForm button {
        background: #4A4DE7;
        border: none;
        color: #fff;
        border-radius: 8px;
        padding: 10px 15px;
        cursor: pointer;
        transition: 0.3s;
    }
    #taskForm button:hover {
        background: #363CCB;
    }
    ul {
        list-style: none;
        padding: 0;
        margin-top: 20px;
    }
    li {
        background: #f8f9fa;
        margin: 8px 0;
        padding: 10px 15px;
        border-radius: 8px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        animation: fadeIn 0.3s ease-in;
    }
    @keyframes fadeIn {
        from {opacity: 0; transform: translateY(-5px);}
        to {opacity: 1; transform: translateY(0);}
    }
    .delete-btn {
        background: #ff4d4d;
        border: none;
        color: white;
        padding: 6px 10px;
        border-radius: 5px;
        cursor: pointer;
        transition: 0.3s;
    }
    .delete-btn:hover {
        background: #e63939;
    }
    #message {
        margin-top: 10px;
        font-weight: 600;
        color: green;
    }
</style>
</head>
<body>
    <div class="todo-container">
        <h2> Simple To-Do App</h2>
        <form id="taskForm" onsubmit="addTask(event)">
            <input type="text" id="task" placeholder="Enter new task..." required>
            <button type="submit">Add</button>
        </form>
        <p id="message"></p>
        <ul id="taskList"></ul>
    </div>

<script>
function loadTasks() {
    fetch("?fetch=1")
    .then(res => res.json())
    .then(tasks => {
        let list = document.getElementById("taskList");
        list.innerHTML = "";
        if (tasks.length === 0) {
            list.innerHTML = "<li style='text-align:center;'>No tasks yet</li>";
            return;
        }
        tasks.forEach(task => {
            let li = document.createElement("li");
            li.innerHTML = `
                ${task.task_name}
                <button class="delete-btn" onclick="deleteTask(${task.id})">Delete</button>
            `;
            list.appendChild(li);
        });
    });
}

function addTask(e) {
    e.preventDefault();
    let taskInput = document.getElementById("task");
    let task = taskInput.value.trim();
    if (task === "") return;

    fetch("", {
        method: "POST",
        headers: {"Content-Type": "application/x-www-form-urlencoded"},
        body: "task=" + encodeURIComponent(task)
    })
    .then(res => res.json())
    .then(data => {
        document.getElementById("message").textContent = data.message;
        taskInput.value = "";
        loadTasks();
    });
}

function deleteTask(id) {
    fetch("?delete=" + id)
    .then(res => res.json())
    .then(data => {
        document.getElementById("message").textContent = data.message;
        loadTasks();
    });
}

loadTasks();
</script>
</body>
</html>
