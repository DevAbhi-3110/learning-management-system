<html>
<head>
<title>Student dashboard</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

</head>

<body style="background-color: linear-gradient(135deg, #e3f2fd, #f5f7fa);
        min-height: 100vh;">
<?php
session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: slogin.php");
    exit();
}

include("conn.php");

$id=$_SESSION['student_id'];
?>


<div class="header" style="background-color:#0d6efd; padding: 12px 0px;width:100%;display:inline-flex;position:fixed;top:0;left:0;z-index:1000;">
<img src="learning.jpg" style="width: 60px;margin-left: 30px;">
<ul style="list-style-type:none;display:inline-flex;padding-left:1000px;">
<li><a href="courses.php" style="text-decoration:none;color:white;padding-left:20px;">View courses</a></li>
<li><a href="assignment.php" style="text-decoration:none;color:white;padding-left:20px;">Submit Assignment</a></li>
<li><a href="logout.php" style="text-decoration:none;color:white;padding-left:20px;">Log out</a></li>
</ul>
</div>

<div class="container" style= "margin: 50px auto;background: #fff; padding: 35px; border-radius: 15px; box-shadow: 0 8px 25px rgba(0,0,0,0.12);" >

<?php

$sql="SELECT * FROM students WHERE id='$id'";
$result=mysqli_query($conn,$sql);

if(mysqli_num_rows($result)>0){
while($row=mysqli_fetch_assoc($result)){

$photo=$row['Filename'];
 echo "
<div class='text-center'>
    <img src='images/$photo'
         alt='Profile Photo'
         style='width:150px;height:150px;border-radius:50%;object-fit:cover;border:4px solid #0d6efd;'>

    <h1>Welcome, ".$row['Name']."</h1>

        <p ><strong>Roll No:</strong> ".$row['Roll']."</p>
        <p><strong>Email:</strong> ".$row['Email']."</p>
        <p><strong>Unique ID:</strong> ".$row['student_id']."</p>
</div>";

}
}
?>
<hr><br>
<h1>My courses</h1>
<table style="width: 100%; margin: 20px auto; border-collapse: collapse;font-family: Arial, sans-serif;box-shadow: 0 2px 8px rgba(0,0,0,0.1);"> 
            <tr>    
                    <th style="background-color: cornflowerblue; color: white; padding: 12px;text-align: center;">id</th>
                    <th style="background-color: cornflowerblue; color: white; padding: 12px;text-align: center;">Course-name</th>
                    <th style="background-color: cornflowerblue; color: white; padding: 12px;text-align: center;">Course-id</th>
                    <th style="background-color: cornflowerblue; color: white; padding: 12px;text-align: center;">Enrollment-date</th>

            </tr>
<?php


$sql = "SELECT * FROM students WHERE id='$id'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

$student_id = $row['student_id'];


$sql2 = "SELECT * FROM enrollments WHERE student_id='$student_id'";
$result2 = mysqli_query($conn, $sql2);

if(mysqli_num_rows($result2) > 0)
{   while($row2= mysqli_fetch_assoc($result2))
    {
        echo "<tr>";
               echo"<td style='color: black; padding: 12px;text-align: center;'>".$row2['id']."</td>";
               echo"<td style='color: black; padding: 12px;text-align: center;'>".$row2['Course_name']."</td>";
               echo"<td style='color: black; padding: 12px;text-align: center;'>".$row2['course_id']."</td>";
               echo"<td style='color: black; padding: 12px;text-align: center;'>".$row2['Enrollment_date']."</td>";
                 "</tr>";
    }
}
else
{
    echo "<tr><td colspan=4 style='text-align:center;'>No result found</tr>";}
?>

</table>




</div>

</body>

</html>