<?php
for($i=1; $i<=5; $i++){
    for($j=5-1; $j>=$i; $j--){
        echo "&nbsp;&nbsp;";
    }
    for($k=1; $k<=$i; $k++){
        echo "*&nbsp;&nbsp;";
    }
    echo "<br>";
}















/*
$rows = 5;
for ($i = 1; $i <= $rows; $i++) {
    
    for ($j = $i; $j < $rows; $j++) {
        echo "_";
    }
   
    for ($k = 1; $k <= $i; $k++) {
        echo "*_";
    }
    echo "<br>";
}

for ($i = $rows - 1; $i >= 1; $i--) {
    
    for ($j = $rows; $j > $i; $j--) {
        echo "&nbsp;&nbsp;";
    }
  
    for ($k = 1; $k <= $i; $k++) {
        echo "*&nbsp;&nbsp;";
    }
    echo "<br>";
}
    */
?>
