<?php
$number = 7; 

echo "<h3>Multiplication Table of $number</h3>";

for ($i = 1; $i <= 10; $i++) {
    echo "$number x $i = " . ($number * $i) . "<br>";
}
?>