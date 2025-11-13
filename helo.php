<?php

$_POST['a']=20;
$_POST['b']=5;
$_POST['operators']= 'mul';

if(isset($_POST['a']) && isset($_POST['b']) && isset($_POST['operators'])){
    $a=$_POST['a'];
    $b=$_POST['b'];
    $operators=$_POST['operators'];
    $result = 0;


    switch($operators){
        case 'add':
            $result=$a + $b;
            echo "Addition : $a + $b = $result";
            break;
        case 'sub':
            $result=$a - $b;
            echo "Subtraction : $a - $b = $result";
            break;
        case 'mul':
            $result=$a * $b;
            echo "Multiplication: $a * $b = $result";
            break;
        case 'div':
            if($b == 0){
                echo "Error : Unable to Calculate";
            }else{
                $result=$a / $b;
                echo "Division: $a / $b = $result";
            }
            break;
        default:
         echo "Failed to calculate the result";
    }
}else{
    echo "Please provide numbers";
}
?>