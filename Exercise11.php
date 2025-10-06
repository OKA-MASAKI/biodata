<?php
$amount_php = 1000;

$rate_usd = 0.018;
$rate_eur = 0.016;
$rate_jpy = 2.7;

$usd = $amount_php * $rate_usd;
$eur = $amount_php * $rate_eur;
$jpy = $amount_php * $rate_jpy;

echo "Amount in PHP: ₱$amount_php <br>";
echo "In USD: $" . number_format($usd, 2) . "<br>";
echo "In EUR: €" . number_format($eur, 2) . "<br>";
echo "In JPY: ¥" . number_format($jpy, 2);
?>
