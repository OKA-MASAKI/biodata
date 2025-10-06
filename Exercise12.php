<?php
$distance = 150; // km
$fuel_consumption = 12; // km per liter
$fuel_price = 70; // per liter

$liters_needed = $distance / $fuel_consumption;
$travel_cost = $liters_needed * $fuel_price;

echo "Distance: $distance km <br>";
echo "Fuel Consumption: $fuel_consumption km/l <br>";
echo "Fuel Price: ₱$fuel_price per liter <br>";
echo "Estimated Travel Cost: ₱" . number_format($travel_cost, 2);
?>
