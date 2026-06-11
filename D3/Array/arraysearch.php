<?php
function search_array($array, $search_value){
    foreach($array as $key => $value){
        if($value==$search_value){
            return $key;
        }
    }
    return -1;
}

$array = array(10,20,30,40,50,60,70,80,90);
$search_value = 70;
$result = search_array($array, $search_value);

if ($result != -1){
    echo "Value $search_value found at index $result";
}
else{
    echo "Value $search_value is not in this array";
}
?>