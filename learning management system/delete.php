<?php
include("conn.php");

if(isset($_GET['id'])){
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    $sql = "DELETE FROM students WHERE student_id='$id'";

    if(mysqli_query($conn, $sql)){
        header("Location: admindash.php");
        exit();
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
}
?>