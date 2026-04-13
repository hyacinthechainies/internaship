<?php
$conn=mysqli_connect("localhost","root","","school_db");
$sql="SELECT * FROM students";
$result=mysqli_query($conn,$sql);
mysqli_close($conn);
?>