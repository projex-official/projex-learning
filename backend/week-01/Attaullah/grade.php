<?php
//Change this value to test different grades (e.g.85,75,65.55,40)
$mark = 54;

if ($mark >= 80){
    echo "Grade: A";
}elseif ($mark >= 70){
    echo "Grade: B";
}elseif($mark >= 60 ){
    echo "Grade: c";
}elseif($mark >= 50){
    echo "Grade: D";
}else {
    echo "Grade: F";
}

?>