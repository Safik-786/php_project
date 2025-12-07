<?php
    $n1= 10;
    $n2= '10';

    echo  "1=".  ($n1 != $n2). '<br>';
    echo  "2=". ($n1 <> $n2 ). '<br>';
    echo  "3=". ($n1 !== $n2) . '<br>';

    echo " Spaceship Operator <br> ";

    $n3= "IT Sector";
    $n3 .= " Site"; 
    echo $n3;
?>