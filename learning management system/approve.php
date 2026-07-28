<?php
include("conn.php");

$id = $_POST['id'];
$action = $_POST['action'];

if ($action == 'accept') {
    mysqli_query($conn, "UPDATE students SET status='Accepted' WHERE id='$id'");

} else {$reason = $_POST['reason'];

    mysqli_query($conn, "UPDATE students SET status='Rejected', reason='$reason' WHERE id='$id'");}

header("Location: admindash.php");
exit;

?>