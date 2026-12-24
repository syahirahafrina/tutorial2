<?php
$favColor = $_GET['color'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Color Picker</title>
</head>
<body bgColor="<?=$favColor?>">

<a href = "switch.php?color=red">Red</a> ||
<a href = "switch.php?color=blue">Blue</a> ||
<a href = "switch.php?color=purple">Purple</a> ||
<a href = "switch.php?color=yellow">Yellow</a>

<hr> 

<?php

echo "<h1> Switch Case </h1>";

$favColor = $_GET['color'];

switch ($favColor) {
    case "red": 
        echo "Your favourite color is red !";
        break; // Stops the execution
    case "blue" :
        echo "Your favourite color is blue!";
        break;
    case "purple":
        echo "Your favourite color is purple!";
        $bgColor = "purple";
        break;
    default :
    echo "Your favourite color is neither red nor blue!";
}

?>

    
</body>
</html>
