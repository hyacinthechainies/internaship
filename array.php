<?php
//indexed array is  array with numeric indexices where value are stored linearly
//$fruits = ["banana","mangoes","avocadoes","orange"];
//echo $fruits[3];
//multidiamension array this is array that contain single or multiple array within it and can be accessed via multiple indeces

$favorite = array(
    array(
        "name" => "igiraneza hyacinthe",
        "mobile" => "0795425124",
        "email" => "hyacinthe7@gamil.com"
    ),
    array(
        "name" => "Muhire paul",
        "mobile" => "0722467819",
        "email" => "muhirepaul@gamil.com",

    ),
     array(
        "name" => "cyiza eleneste",
        "mobile" => "0781234567",
        "email" => "cyizaeleneste@gmail.com",
)
);
echo "igiraneza hyacinthe your email-id is : " . $favorite[0]["email"], "<br>";
echo "cyiza eleneste your mobile number is : " . $favorite[2]["mobile"], "<br";
echo "your name is : " . $favorite[1]["name"];
?>