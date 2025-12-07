<?php
    echo <<<Mydata
        This is first line "Safik" <br>
        This is second line.<br>
    Mydata;

    $var= <<<Mydata
        This is first line "Safik" 
        This is second line. <br>
    Mydata; 

    echo $var;

    $value= 50;
    echo "Value is $value <br>";

    if ($value >30):
        echo "yes";
    else:
        echo "no";
    endif;


?>