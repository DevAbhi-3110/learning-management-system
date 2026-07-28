<?php
include("conn.php");

$course_id=$_POST['id'];
$course=$_POST['title'];
$difficulty=$_POST['difficulty'];
$category=$_POST['category'];
$description=$_POST['description'];
$duration=$_POST['duration'];

$sql="INSERT INTO courses(Course_id,Course_name,Category,Difficulty,Duration,Description)VALUES('$course_id','$course','$category','$difficulty','$duration','$description')";

if(mysqli_query($conn,$sql)){
echo"<script>
            alert('Course added successfully');
            window.location.href='admindash.php';
        </script>";
}


else{
echo"<script>
            alert('Error');
            window.location.href='admindash.php';
        </script>";
}
    
mysqli_close($conn);





?>