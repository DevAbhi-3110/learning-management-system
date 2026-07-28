<?php
include("conn.php");

$id=$_POST['id'];
$title=$_POST['assignment'];

$filename="";
$path="";


if(isset($_FILES['upload']))
{

    $filetmppath=$_FILES['upload']['tmp_name'];

    $filename=$_FILES['upload']['name'];

    $path="assignments/".$filename;


    if(!move_uploaded_file($filetmppath,$path))
    {
        echo "File upload failed";
        exit();
    }

}



$sql="INSERT INTO assignments(student_id, Assignment_title, filename, path)
VALUES('$id','$title','$filename','$path')";


if(mysqli_query($conn,$sql))
{
    echo"
    <script>
    alert('Submission successful');
    window.location.href='studentdash.php';
    </script>";
}
else
{
    echo"
    <script>
    alert('Error');
    window.location.href='studentdash.php';
    </script>";
}


mysqli_close($conn);

?>