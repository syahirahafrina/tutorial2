<?php
echo "<h1> Numeric Array </h1>";

$colors = ["Red", "Green","Blue","Pink","Purple"];

$colors[] = "Yellow";
$colors[] = "Purple";
$colors[] = "Margenta";

echo $colors[3];

for ($i = 0; $i < count ($colors); $i++) {
    echo "Color : " .$colors[$i] . "<br>";
}

echo "<hr><h3> Associative Array</h3>";

//Syntax : "key" => "Value"


$student_age = [
    "Afrina" => 20,
    "Nafisya" => 19,
    "Sufina" => 22,

];

echo "Umur Pelajar : " . $student_age["Afrina"] . "Years Old";
echo "<br><br>";

//Loopping untuk display semua data dlm array
foreach ($student_age as $name => $age){
    echo "$name is $age years Old <br>" ;
}

echo "<hr><h3> Multidimensional Array</h3>";

$students = [
  ["Afrina", 20, "Perak"],
  ["Sufina", 22, "Johor"],
  ["Nafisya", 19, "Kedah"]
];

// Accessing: [Row][Column]
echo  "Name : " . $students[0][0]. "<br>";
echo  "Negeri : " . $students[0][2]. "<br>"; 

//Display semua data
foreach ($students as $data){
    echo "Name : " . $data[0] . 
    "<br> Age : " . $data[1] .
    "<br> State : " . $data[2] . "<br><br>";
}
