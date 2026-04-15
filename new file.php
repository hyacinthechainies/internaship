<?php
$num=4;
if ($num>=0 &&  $num<=20){
    if ($num % 2==0) {
        $result= $num/2;
        echo "the number even ?($num).the result is ($result)";
        
        }
    else{

$result= $num**2;
echo "the number was $num the number is odd. we multiplied it by 2 this is the result $result";
 }
}else{

    echo "this number is not in any range btn 0-20";
}
?>fil