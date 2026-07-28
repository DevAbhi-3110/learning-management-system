<html>
<head>
<title>Enrollment</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <style>
body{
    background: linear-gradient(135deg, #e3f2fd, #f5f7fa);
    min-height: 100vh;
    font-family: Arial, sans-serif;
}

.header{
    background: #0d6efd;
    padding: 12px 0;
    width: 100%;
    display: flex;
    align-items: center;
    position: fixed;
    top: 0;
    left: 0;
    z-index: 1000;
}

.header img{
    width: 60px;
    margin-left: 30px;
}

.enrollment-card{
    max-width: 700px;
    margin: 100px auto 40px;
    background: #fff;
    padding: 35px;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.12);
}

.enrollment-card h1{
    text-align: center;
    color:black;
    margin-bottom: 25px;
    font-weight: 700;
}

.course-details{
    background: #f8f9fa;
    border-left: 5px solid #0d6efd;
    padding: 15px;
    border-radius: 10px;
    margin-bottom: 25px;
}

.form-label{
    font-weight: 600;
    color: #333;
}

.form-control{
    border-radius: 10px;
    padding: 10px;
    border: 1px solid #ced4da;
}

.form-control:focus{
    border-color: #0d6efd;
    box-shadow: 0 0 8px rgba(13,110,253,0.25);
}

.btn-enroll{
    width: 100%;
    background: #0d6efd;
    color: white;
    border: none;
    padding: 12px;
    border-radius: 10px;
    font-size: 18px;
    font-weight: 600;
    transition: 0.3s;
}

.btn-enroll:hover{
    background: #0b5ed7;
    transform: translateY(-2px);
}

hr{
    border: 1px solid #dee2e6;
}
.course-details{
    background: linear-gradient(135deg,#0d6efd,#4f8cff);
    color:white;
    padding:20px;
    border-radius:15px;
    margin-bottom:25px;
    box-shadow:0 8px 20px rgba(13,110,253,.25);
}

.course-details h4{
    font-weight:700;
    margin-bottom:15px;
}

.course-details p{
    margin-bottom:8px;
}

.form-control{
    height:50px;
}

.btn-enroll{
    background:linear-gradient(135deg,#0d6efd,#4f8cff);
    box-shadow:0 6px 15px rgba(13,110,253,.3);
}
</style>
</head>
<body>

<body style="background-color: linear-gradient(135deg, #e3f2fd, #f5f7fa);
        min-height: 100vh;">

<div class="header" style="background-color:#0d6efd; padding: 12px 0px;width:100%;display:inline-flex;position:fixed;top:0;left:0;z-index:1000;">
<img src="learning.jpg" style="width: 60px;margin-left: 30px;">
</div>
<?php
    include("conn.php");
if(isset($_GET['Course_id']))
{
    $id = $_GET['Course_id'];

    $sql = "SELECT * FROM courses WHERE Course_id='$id'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0)
    {
        $row = mysqli_fetch_assoc($result);
    }
    else
    {
        die("Course not found");
    }
}
else
{
    die("Course ID not received");
}
?><div class="enrollment-card">

    <h1>Course Enrollment</h1>

    <div class="course-details">
        <h4><?php echo $row['Course_name']; ?></h4>

        <div class="row mt-3">
            <div class="col-md-6">
                <p><strong>Course ID:</strong>
                    <?php echo $row['Course_id']; ?>
                </p>
            </div>

            <div class="col-md-6">
                <p><strong>Category:</strong>
                    <?php echo $row['Category']; ?>
                </p>
            </div>

            <div class="col-md-6">
                <p><strong>Difficulty:</strong>
                    <?php echo $row['Difficulty']; ?>
                </p>
            </div>

            <div class="col-md-6">
                <p><strong>Duration:</strong>
                    <?php echo $row['Duration']; ?>
                </p>
            </div>
        </div>

        <p class="mt-2">
            <?php echo $row['Description']; ?>
        </p>
    </div>

    <form action="insenroll.php" method="post">

        <input type="hidden" name="cid"
               value="<?php echo $row['Course_id']; ?>">

        <input type="hidden" name="cname"
               value="<?php echo $row['Course_name']; ?>">

        <div class="mb-3">
            <label class="form-label">Student ID</label>
            <input type="text"
                   name="id"
                   id="id"
                   class="form-control"
                   placeholder="Enter Student ID"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Student Name</label>
            <input type="text"
                   name="name"
                   class="form-control"
                   placeholder="Enter Full Name"
                   required>
        </div>

        <button type="submit" onclick="enroll()" class="btn-enroll">
            Enroll in <?php echo $row['Course_name']; ?>
        </button>

    </form>

</div>
<script>
let id=document.getElementById('id').value.trim();
let name=document.getElementById('name').value.trim();

if(id==""){
alert("Please enter student-id");
return false;
}

if(name==""){
alert("Please enter Student name")
return false;
}

</script>
</body>
</html>