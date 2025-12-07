<?php
    
    function display($a, $b='Safik', $c=20)  {
        echo $a . "--------". $b ."-------". $c ;
    }

    // display(20 );

    function sum(int $a, int $b){
        return ($a +$b);
    }
    echo sum(2.4, 5.6)."<br>";

    function sum2(int $a, int $b){
        return ($a +$b);
    }
    echo sum2(2, "30")."<br>";              // 32- as strict mode is off
    // echo sum2(2, "safik")."<br>";           // error


    declare(strict_type= 1);
    function str_concat(string $a, string $b){
        return ($a . $b);
    }
    echo str_concat("Safik", "320");        // safik320 
    echo str_concat("Safik", 2332);         //Error
?> 