<html>
<head>
<title>Assignments</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

body{
    background: linear-gradient(135deg,#e3f2fd,#f8fafc);
    min-height:100vh;
    color:#333;
}

.header{
    background: linear-gradient(135deg,#0d6efd,#4f8cff);
    padding:15px 30px;
    display:flex;
    align-items:center;
    box-shadow:0 4px 15px rgba(0,0,0,0.1);
}

.header img{
    width:60px;
    border-radius:12px;
    background:white;
    padding:4px;
}

.container{
    width:90%;
    max-width:1200px;
    margin:40px auto;
    background:#fff;
    padding:30px;
    border-radius:20px;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
}

.container h1{
    color:black;
    margin-bottom:25px;
    font-size:32px;
    font-weight:700;
}

.search-form{
    display:flex;
    gap:10px;
    margin-bottom:25px;
}

.search-form input{
    flex:1;
    max-width:350px;
    height:48px;
    padding:0 18px;
    border:1px solid #dce3ea;
    border-radius:50px;
    outline:none;
    font-size:15px;
    transition:0.3s;
}

.search-form input:focus{
    border-color:#0d6efd;
    box-shadow:0 0 0 4px rgba(13,110,253,0.15);
}

.search-form button{
    width:55px;
    border:none;
    border-radius:50%;
    background:#0d6efd;
    color:white;
    cursor:pointer;
    font-size:18px;
    transition:0.3s;
}

.search-form button:hover{
    background:#0b5ed7;
    transform:translateY(-2px);
}

table{
    width:100%;
    border-collapse:collapse;
    overflow:hidden;
    border-radius:15px;
    box-shadow:0 4px 15px rgba(0,0,0,0.08);
}

thead tr{
    background:linear-gradient(135deg,#0d6efd,#4f8cff);
}

th{
    color:white;
    padding:16px;
    text-align:center;
    font-weight:600;
    letter-spacing:0.5px;
}

td{
    padding:14px;
    text-align:center;
    border-bottom:1px solid #eef2f7;
}

tbody tr{
    transition:0.3s;
}

tbody tr:nth-child(even){
    background:#f8fbff;
}

tbody tr:hover{
    background:#eaf4ff;
    transform:scale(1.005);
}

.no-record{
    padding:20px;
    text-align:center;
    color:#6c757d;
    font-weight:500;
}

@media(max-width:768px){
    .container{
        width:95%;
        padding:20px;
    }

    .container h1{
        font-size:24px;
    }

    table{
        display:block;
        overflow-x:auto;
    }

    .search-form{
        flex-direction:column;
    }

    .search-form input{
        max-width:100%;
    }

    .search-form button{
        width:100%;
        border-radius:50px;
        height:48px;
    }
}
</style>
</head>
<body style="background-color: linear-gradient(135deg, #e3f2fd, #f5f7fa);
        min-height: 100vh;">

<div class="header" style="background-color:#0d6efd; padding: 12px 0px;width:100%;display:inline-flex;">
<img src="learning.jpg" style="width: 60px;margin-left: 30px;">
</div>

    <div class="container" style= "margin: 50px auto;background: #fff; padding: 35px; border-radius: 15px; box-shadow: 0 8px 25px rgba(0,0,0,0.12);" >

        <h1>Enrollment list </h1>
<?php
include("conn.php");

if(isset($_GET['search'])){
$search=mysqli_real_escape_string($conn,$_GET['search']);

$sql="SELECT * FROM enrollments 
WHERE course_id LIKE '%$search%'
OR student_id LIKE '%$search%'
OR student_name LIKE '%$search%'
OR course_name LIKE '%$search%'
";

}
else{

$sql = "SELECT * FROM enrollments";
}

$result=mysqli_query($conn,$sql);

if(!$result){
    die(mysqli_error($conn));
}

?>
<form method="get" action="" style="display:inline-flex;">
<input type="search" placeholder="Search" name="search" style=" border-radius:40px 40px 40px 40px;
            height:40px;
            width:270px;
        ">

<button type="submit"
        style="
            width:70px;
            border:1px solid #ced4da;
            border-left:none;
            border-radius:40px 40px 40px 40px;
        
        "
    >
        <i class="bi bi-search"></i>
    </button>
</form>

<table style="width: 100%; margin: 20px auto; border-collapse: collapse;font-family: Arial, sans-serif;box-shadow: 0 2px 8px rgba(0,0,0,0.1);"> 
    <tr>
    <th style="background-color: cornflowerblue; color: white; padding: 12px;text-align: center;">id</th>
    <th style="background-color: cornflowerblue; color: white; padding: 12px;text-align: center;">Course-id</th>
    <th style="background-color: cornflowerblue; color: white; padding: 12px;text-align: center;">student-id</th>
    <th style="background-color: cornflowerblue; color: white; padding: 12px;text-align: center;">Enrollment-date</th>
    <th style="background-color: cornflowerblue; color: white; padding: 12px;text-align: center;">Student-name</th>
    <th style="background-color: cornflowerblue; color: white; padding: 12px;text-align: center;">course-name</th>
    </tr>
    <?php

if($result->num_rows>0){
while($row=$result->fetch_assoc()){
  echo"<tr>";
            echo "<td style='padding: 12px; text-align: center; color: black;'>" . $row['id'] . "</td>";      
            echo "<td style='padding: 12px; text-align: center; color: black;'>" . $row['course_id'] . "</td>";
            echo "<td style='padding: 12px; text-align: center; color: black;'>" . $row['student_id'] . "</td>";
            echo "<td style='padding: 12px; text-align: center; color: black;'>" . $row['Enrollment_date'] . "</td>";
            echo "<td style='padding: 12px; text-align: center; color: black;'>" . $row['student_name'] . "</td>";
             echo "<td style='padding: 12px; text-align: center; color: black;'>" . $row['Course_name'] . "</td>";
                echo"</tr>";
}
}


else{
    echo "<tr><td colspan='6' style='text-align:center;'>No record found</td></tr>";
}

?>
</table>
</div>
</body>
</html>