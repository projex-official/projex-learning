<?php
//part 1: array of five cities using foreach
echo "<hs3>Cities I want to visit:<br></h3>";
$cities = ["Murree", "Swat", "Kashmir", "Skardu", "Hunza"];

foreach($cities as $city){
    echo $city . "<br>";
}
echo "<hr>";

//Part 2: Multiplcation table of 5 using a for loop
echo "<h3>Table of 5:</h3>";
for ($i = 1; $i <= 10; $i++){
    $result = 5 * $i;
    echo "5 x " . $i . " = " . $result . "<br>";
}


?>