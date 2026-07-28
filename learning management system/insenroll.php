<?php
include("conn.php");

$cid=$_POST['cid'];
$cname=$_POST['cname'];
$id=$_POST['id'];
$name=$_POST['name'];
$date=date('Y-m-d');

$sql="SELECT * FROM students WHERE student_id='$id'";

$result=mysqli_query($conn,$sql);
if(mysqli_num_rows($result)==0){
echo"<script>
alert('Student not found');
            window.location.href='courses.php';
</script>";
exit();
}

else{
$sql2="INSERT INTO enrollments(course_id,student_id,Enrollment_date,student_name,Course_name)VALUES('$cid','$id','$date','$name','$cname')";

if(mysqli_query($conn,$sql2)){
    echo"<script>
            alert('Enrollment successfully');
            window.location.href='courses.php';
        </script>";
}
else{
    echo"<script>
            alert('Error');
            window.location.href='courses.php';
        </script>";

}
}

?>