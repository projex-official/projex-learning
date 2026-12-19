<?php

// 1. Check if a number is even
function isEven(int $n) {
    return ($n % 2 === 0) ? "Yes ($n is even)" : "No ($n is odd)";
}

// 2. Convert Celsius to Fahrenheit
function celsiusToFahrenheit(float $c) {
    return ($c * 9 / 5) + 32;
}

// 3. Get grade based on marks
function getGrade(int $marks) {
    if ($marks >= 80) {
        return "A";
    } elseif ($marks >= 70) {
        return "B";
    } elseif ($marks >= 60) {
        return "C";
    } elseif ($marks >= 50) {
        return "D";
    } else {
        return "F";
    }
}

echo "<h2>isEven()</h2>";
echo isEven(10) . "<br>";
echo isEven(7) . "<br>";

echo "<h2>celsiusToFahrenheit()</h2>";
echo "0°C = " . celsiusToFahrenheit(0) . "°F<br>";
echo "37°C = " . celsiusToFahrenheit(37) . "°F<br>";

echo "<h2>getGrade()</h2>";
echo "Marks 85: Grade " . getGrade(85) . "<br>";
echo "Marks 64: Grade " . getGrade(64) . "<br>";

?>
