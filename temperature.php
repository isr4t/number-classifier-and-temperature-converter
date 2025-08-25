<?php

$temperature = 100; 
$scale = "C"; // "C" for Celsius, "F" for Fahrenheit

if ($scale == "C") {
    // Convert Celsius to Fahrenheit
    $converted = ($temperature * 9/5) + 32;
    echo "$temperature °C = $converted °F";
} elseif ($scale == "F") {
    // Convert Fahrenheit to Celsius
    $converted = ($temperature - 32) * 5/9;
    echo "$temperature °F = $converted °C";
} else {
    echo "Invalid scale! Use 'C' for Celsius or 'F' for Fahrenheit.";
}
?>
