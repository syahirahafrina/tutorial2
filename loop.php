<?php
echo "<h1> Loop Method </h1>";

for ($x = 0; $x <= 10; $x += 2) {
echo "Even number: $x <br>";
}

echo "<hr>";

echo "<h2> Multiplication table </h2>";

for ($i = 1; $i <= 12; $i++) {
    $result = $i * 8;
    echo "$i x 8 = $result <br> ";
}
?>