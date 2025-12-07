<?php  
    foreach ($_REQUEST as $key => $value){
        if(is_array($value)){
            foreach ($value as $data){
                echo $key . '= '. $data. '<br>';
            }
        }else{
            echo $key . '= '. $value. '<br>';
        }
    }
?>