<?php
$servername = "localhost";
$username= "root";
$password = "";
$dbname="school_db";
$conn=mysqli_connect($servername,$username,$password,$dbname);
$sql= "INSERT INTO students (first_name,last_name,class,age) VALUES ('UKWISHAKA','siriyac','l3sod',15),
('ZABERA','muhawenimana','S5 acc',17),
('HADIA','micomyiza','p4',8),
('IGIRANEZA','kubwimana','l4sod',18),
('cyisa','ereneste','l4trs',20)";
$insert = mysqli_query($conn,$sql);
if ($insert){
    echo "new record created successfully";
}else{
    //echo "Error:" . "<br>" . $sql . "<br>" . mysqli_query($conn);
    echo "No record created successfully";
}
mysqli_close($conn);
?>