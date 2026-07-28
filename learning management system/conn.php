<?php
$servername="localhost";
$username="root";
$password="";
$dbname="learning";

$conn=mysqli_connect($servername,$username,$password,$dbname);

if(!$conn){
    die("connection failed". mysqli_connect_error());
}

else{
$sql="SELECT * FROM students";
$result=$conn->query($sql);
}

?>