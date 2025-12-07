<?php
    $a= 20;
    function add($b){
        global $a;
        echo $a;

        echo $b .'<br/>';
    }
    add(30);

    echo isset($a).'<br/>';
    echo isset($v);
?> 
