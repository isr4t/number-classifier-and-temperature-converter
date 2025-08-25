<?php

$number = -4;

// Check Positive or Negative
if ($number > 0) {
    $sign = "Positive";
} elseif ($number < 0) {
    $sign = "Negative";
} else {
    $sign = "Zero";
}

// Check Even or Odd (only if not zero)
if ($number == 0) {
    $parity = "Neither Even nor Odd";
} elseif ($number % 2 == 0) {
    $parity = "Even";
} else {
    $parity = "Odd";
}

// Show Output
if ($number == 0) {
    echo "The number $number is $sign ($parity).";
} else {
    echo "The number $number is $sign and $parity.";
}
?>
