<?php

$item = "coffee";
echo "<h3> COFFEE SHOP </h3>";

switch ($items) {
  case "coffee":
        $price = 1.00;
        break; // Stops the execution
  case "tea":
       $price = 0.80;
        break;
  case "cappuccino":
        $price = 5.00;
        break;
  case "orange":
        $price = 2.50;
        break;
 default:
        $price = 0;
        echo "Item not available";
}

$total = $price * 15;
echo "Item Name : $item <br>";
echo "Price per item :RM " . number_format($price, 2);
echo "<br>Total : RM " . number_format($total, 2);

?>
    