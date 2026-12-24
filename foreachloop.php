<?php
$students = ["Pica", "Sangat", "Busuk"];
foreach ($students as $name) {
 echo "Student Name: $name <br>";
}

echo "<hr>";

echo "<h3> Function Method </h3>";
function greetStudent($name)
{
echo "Hello $name , welcome to Full Stack class!<br>";
}

function greetStudentClass($name , $class)
{
echo "Hello $name ,from class $class <br>";
}



$studentName = ["Sufina" , "Pica", "Intan" , "Siti" , "Busuk"];
foreach ($studentName as $namaPelajar) {
    greetStudent($namaPelajar);
    echo"<hr>";
} 

// Calling the function
greetStudentClass("Afrina" , "DIT1B");


echo "<hr>";

function calculateTotal($price, $quantity) {
$total = $price * $quantity;
return $total; // Sends the result back
}
$bill = calculateTotal(10, 5);
echo "Total Bill: RM " . $bill;

echo"<hr>";

function checkBMI($weight , $height) {
$BMI = $weight / ($height * $height);
return $BMI; // Sends the result back
}
$BMI2 = checkBMI(60, 1.63);
echo "BMI : " . number_format($BMI2 , 2);

echo"<hr>";

echo "<h3> Built In Function </h3>";

echo "Strlen <br>";
$password = "password123";

$checkPassword = strlen($password);
$cleanPassword = trim($password);

echo $checkPassword;
echo"<br>";
echo strlen($cleanPassword);

if ($checkPassword >= 8) {
    echo "<br>Pendaftaran Dibenarkan";
}else{
    echo "Password kurang dari 8 Karekter";
}

echo "<br>";
echo strtolower($password);

?>