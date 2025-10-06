<?php
$sentence = "PHP is a powerful server-side scripting language.";

echo "Original Sentence: $sentence <br>";
echo "Number of Characters: " . strlen($sentence) . "<br>";
echo "Number of Words: " . str_word_count($sentence) . "<br>";
echo "Uppercase: " . strtoupper($sentence) . "<br>";
echo "Lowercase: " . strtolower($sentence) . "<br>";
?>
