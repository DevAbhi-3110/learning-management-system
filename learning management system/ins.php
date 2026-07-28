<?php
include("conn.php");

$roll=$_POST['roll'];
$name=$_POST['name'];
$email=$_POST['mail'];
$pass=$_POST['pass'];
$unique='STU'.rand(0000,9999);
$filename="";
$path="";

$check="SELECT * FROM students WHERE Roll='$roll'OR Email='$email'";
$result=mysqli_query($conn,$check);

if(mysqli_num_rows($result)>0){
echo"<script>
            alert('user already exists');
            window.location.href='register.php';
        </script>";
}

else{

        if(isset($_FILES['img'])){

        $filetmppath=$_FILES['img']['tmp_name'];
        $filename=$_FILES['img']['name'];
        $path="images/".$filename;

if(!move_uploaded_file($filetmppath,$path)){
echo"file upload failed";
exit();
}
        }

$sql="INSERT INTO students (Roll,Name,Email,Pass,Filename,Filepath,Student_id)VALUES('$roll','$name','$email','$pass','$filename','$path','$unique')";

if(mysqli_query($conn,$sql)){
echo"<script>
            alert('Registration successfull');
            window.location.href:'register.php';
        </script>";
}


else{
echo"<script>
            alert('Error');
            window.location.href:'register.php';
        </script>";
}
}
mysqli_close($conn);

?>