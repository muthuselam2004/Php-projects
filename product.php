<?php

$host = 'localhost';
$username = 'root';
$password = '';
$dbname = 'adddatabase';
$port = 3307;


$conn=new mysqli($host,$username,$password,$dbname,$port);
if($conn->connect_error){
    die('Connection Failed'. $conn->connect_error);
}

$message = '';

if(isset($_POST['save'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $price= $_POST['price'];
    $description = $_POST['description'];

    if(!empty($name)&&!empty($price)&&!empty($description)){
        if(!empty($id)){
            $sql = "UPDATE products SET name = '$name',price = '$price',description='$description'";
            $conn->query($sql);
            $message = "<p class = 'success'>Products Updated Successfully</p>";
        }else{
            $sql = "INSERT INTO products(name,price,description)VALUES('$name','$price','$description')";
            $conn->query($sql);
            $message = "<p class= 'success'>Products Added Successfully</p>";
        }
    }else{
        $message = "<p class = 'error'>Please fill all the Fields</p>";
    }
}

if(isset($_POST[""])){}





?>