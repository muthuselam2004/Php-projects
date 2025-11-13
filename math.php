<?php
echo "Hello, World!";
?>
<br>



<?php
$a = 10;
$b = 5;

echo "Addition: " . ($a + $b) . "<br>";
echo "Subtraction: " . ($a - $b) . "<br>";
echo "Multiplication: " . ($a * $b) . "<br>";
echo "Division: " . ($a / $b);
?>
<br>


<?php
$marks = 65;

if ($marks >= 90) {
    echo "Grade : A+";
} elseif ($marks >= 85) {
    echo "Grade : A";
} elseif ($marks >= 70) {
    echo "Grade : B";
} elseif ($marks >= 65) {
    echo "Grade : C";
} else {
    echo "Grade : D";
}


?>
<br>

<?php
for ($i = 1; $i <= 5; $i++) {
    echo "This is line number $i <br>";
}
?>


<?php
$colors = array("Red", "Green", "Blue");

foreach ($colors as $color) {
    echo $color . "<br>";
}
?>


<?php

function helo($name){
    return "Hello,".$name."!";
}
echo helo("Muthu Selvam");

?>


<?php
$fruits = array("Apple","Banana","Cherry","date");

echo "fruits List:<br>";
foreach ($fruits as $fruit) {
    echo $fruit ."<br>";
}
?>

<?php

$person = array(
    "name" => "Santhosh",
    "age" => 21,
    "email" => "santhosh123@gmail.com"
);

echo "<br>Person details:<br>";
foreach ($person as $key => $value) {
    echo ucfirst($key) . ":" . $value . "<br>";
}

?>

<?php

$students = [
    [
        "name" => "karthic",
        "scores" => ["Math" => 85, "Physics" => 90, "Chemistry" => 78]
    ],
    [
        "name" => "Nandha",
        "scores" => ["Math" => 72, "Physics" => 80, "Chemistry" => 88]
    ],
    [
        "name" => "Sathya",
        "scores" => ["Math" => 95, "Physics" => 85, "Chemistry" => 92]
    ]
];

foreach ($students as $student) {
    $total = 0;
    $count = 0;

    foreach ($student['scores'] as $subject => $score) {
        
        printf("%-8s scored %3d in %-10s\n", $student['name'], $score, $subject);
        $total += $score;
        $count++;
    }

    $average = $total / $count;
    printf("Total score for %s: %3d\n", $student['name'], $total);
    printf("Average score for %s: %.2f\n", $student['name'], round($average, 2));
    echo "------------------\n";
}

$data = [
    [1, 2, [3, 4]],
    [5, 6, [7, 8]]
];

foreach ($data as list($a, $b, list($c, $d))) {
    printf("a = %d, b = %d, c = %d, d = %d\n", $a, $b, $c, $d);
}
?>




