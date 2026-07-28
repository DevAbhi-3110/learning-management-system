<html>
<head>
<title>Admin dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">


<style>
body{
    margin:0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg,#e3f2fd,#f5f7fa);
    min-height:100vh;
    color:#333;
}

.header{
    background: rgba(13,110,253,0.95);
    backdrop-filter: blur(10px);
    padding:12px 25px;
    width:100%;
    display:flex;
    align-items:center;
    justify-content:space-between;
    position:fixed;
    top:0;
    left:0;
    z-index:1000;
    box-shadow:0 4px 15px rgba(0,0,0,0.15);
}

.header img{
    width:60px;
    border-radius:10px;
}

.header ul{
    list-style:none;
    display:flex;
    margin:0;
    padding:0;
    gap:20px;
}

.header ul li a{
    text-decoration:none;
    color:white;
    font-weight:500;
    padding:8px 14px;
    border-radius:8px;
    transition:all 0.3s ease;
}

.header ul li a:hover{
    background:rgba(255,255,255,0.2);
    color:#fff;
}

.container{
    max-width:1200px;
    margin:120px auto 40px;
    background:#fff;
    padding:35px;
    border-radius:20px;
    box-shadow:0 10px 30px rgba(0,0,0,0.1);
}

.container h1{
    font-weight:700;
    color:#0d6efd;
}

.container h4{
    color:#6c757d;
    font-weight:400;
}

.container h5{
    margin-top:25px;
    font-weight:600;
    color:#444;
}

hr{
    border:none;
    height:2px;
    background:linear-gradient(to right,#0d6efd,#6ea8fe);
    margin:20px 0;
}

table{
    width:100%;
    border-collapse:collapse;
    overflow:hidden;
    border-radius:15px;
    background:#fff;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
}

thead th,
th{
    background:black;
    color:white;
    padding:15px;
    text-align:center;
    font-weight:600;
}

td{
    padding:14px;
    text-align:center;
    border-bottom:1px solid #eee;
}

tr:nth-child(even){
    background:#f8f9fa;
}

tr:hover{
    background:#e9f3ff;
    transition:0.3s;
}

.btn-action{
    padding:8px 15px;
    border:none;
    border-radius:8px;
    color:white;
    text-decoration:none;
    font-size:14px;
    transition:0.3s;
}

.btn-approve{
    background:#198754;
}

.btn-reject{
    background:#dc3545;
}

.btn-action:hover{
    transform:translateY(-2px);
    opacity:0.9;
}

@media(max-width:992px){

    .header{
        flex-direction:column;
        gap:10px;
        padding:15px;
    }

    .header ul{
        flex-wrap:wrap;
        justify-content:center;
    }

    .container{
        margin-top:180px;
        padding:20px;
    }

    table{
        display:block;
        overflow-x:auto;
    }
}
</style>
<body>
<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: alogin.php");
    exit();
}
?>
<div class="header">
    <img src="learning.jpg">
    <ul>
        <li><a href="students.php">View Students</a></li>
        <li><a href="register.php">Add Student</a></li>
        <li><a href="create.php">Create courses</a></li>
        <li><a href="courses.php">View courses</a></li>
        <li><a href="crs.php">Students enrolled in courses</a></li>
        <li><a href="assign.php">Assignments</a></li>
        <li><a href="logout.php">Log out</a></li>
    </ul>
</div>

<div class="container">
<h1 style="color:black;">Hii,Admin<h1><hr>
<h3 style="color:black;">Pending request</h3>
<table>
<tr>
    <th>Roll no</th>
    <th>Name</th>
    <th>Email</th>
    <th>Student-id</th>
    <th>Status</th>
    <th>Action</th>
</tr>
<?php
include("conn.php");

$sql="SELECT * FROM students WHERE status='pending'";
$result=mysqli_query($conn,$sql);

if($result->num_rows>0){
    while($row=$result->fetch_assoc()){
        echo"<tr>";
                echo"<td>".$row['Roll']."</td>";
                echo"<td>".$row['Name']."</td>";
                echo"<td>".$row['Email']."</td>";
                echo"<td>".$row['student_id']."</td>";
                echo"<td>".$row['status']."</td>";
                echo "<td style='padding: 12px; text-align: center; color: black; display:inline-flex;'>
                    <form method='POST' action='approve.php' style='margin:0;'>
                        <input type='hidden' name='id' value='" . $row['id'] . "'>
                        <button type='submit' name='action' value='accept' class='btn btn-success btn-sm me-1'>Accept</button>
                        </form>
            <button type='button'
                    class='btn btn-danger btn-sm'
                    data-bs-toggle='modal'
                data-bs-target='#mymodal'
                    data-id='" . $row['id'] . "'>
                Reject
            </button>
                    
                </td>";
            echo"</tr>";
    }
}
else{
    echo"<tr><td colspan=6>No record found</td></tr>";  
}

?>
</table><hr><br>
<h3 style="color:black;">Approved students</h3>
<table>
        <tr>        
            <th>Roll no</th>
            <th>Name</th>
            <th>Email</th>
            <th>Student-id</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

<?php
include("conn.php");

$sql="SELECT * FROM students WHERE status='Accepted'";
$result=mysqli_query($conn,$sql);

if($result->num_rows>0){
while($row=$result->fetch_assoc()){
echo"<tr>";
        echo"<td>".$row['Roll']."</td>";
        echo"<td>".$row['Name']."</td>";
        echo"<td>".$row['Email']."</td>";
        echo"<td>".$row['student_id']."</td>";
        echo"<td>".$row['status']."</td>";
        echo "<td>
        <a href='delete.php?id=".$row['student_id']."'
           class='btn-delete'
           onclick=\"return confirm('Are you sure you want to delete this student?');\">
           Delete
        </a>
      </td>";
        echo"</tr>";
    
}
}
else{
    echo"<tr><td colspan=5>No records found</td></tr>";
}
?>
</table>
    <div class="modal fade" id="mymodal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">

                <form method="POST" action="approve.php">

                    <div class="modal-header">
                        <h5 class="modal-title">Reject Request</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">

                        <input type="hidden" name="id" id="cancelled">

                        <label class="form-label">Reason</label>
                        <textarea name="reason" class="form-control" rows="4" required></textarea>

                    </div>

                    <div class="modal-footer">
                        <button type="submit" name="action" value="reject" class="btn btn-danger">
                            Submit
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


<script>
 var cancelrequest = document.getElementById('mymodal');

    cancelrequest.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        document.getElementById('cancelled').value = button.getAttribute('data-id');
   
})



</script>
</body>
</html>








