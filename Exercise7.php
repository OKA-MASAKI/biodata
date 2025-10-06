<?php
$weight = 60; // kg
$height = 1.65; // meters

$bmi = $weight / ($height * $height);

echo "Weight: $weight kg <br>";
echo "Height: $height m <br>";
echo "BMI: " . round($bmi, 2);
?>
