<?php 
$name = "Abu";
$marks = 75;

if ($marks >= 80) {
    $grade = "A";
} elseif ($marks >= 70) {
    $grade = "B";
} elseif ($marks >= 60) {
    $grade = "C";
} elseif ($marks >= 50) {
    $grade = "D";
} else {
    $grade = "E";
}

echo "Name: ".$name. "<br>"; 
echo "Marks: ".$marks. "<br>";
echo "Grade: ".$grade. "<br><br>";

$name = "Raj"; 
$marks = 85; 

echo "Name: ".$name. "<br>";
echo "Marks: ".$marks. "<br>";
echo "Grade: ".$grade. "<br>";

?>