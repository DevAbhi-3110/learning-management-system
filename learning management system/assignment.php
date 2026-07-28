
<html>
<head>
<title>Submit assignment</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

<style>
    body{
    background: linear-gradient(135deg,#0f172a,#1e40af,#3b82f6);
    min-height: 100vh;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.navbar-custom{
    background: rgba(255,255,255,0.12);
    backdrop-filter: blur(12px);
    padding: 15px 20px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    display: inline-flex;
    width: 100%;
    align-items: center;
}

.logo{
    width: 60px;
    height: 60px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid white;
}

.register-card{
    max-width: 550px;
    margin: 50px auto;
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(15px);
    padding: 35px;
    border-radius: 20px;
    border: 1px solid rgba(255,255,255,0.2);
    box-shadow: 0 10px 35px rgba(0,0,0,0.25);
}

.register-card h2{
    text-align: center;
    color: white;
    margin-bottom: 25px;
    font-weight: 700;
    letter-spacing: 1px;
}

.form-label{
    font-weight: 600;
    color: white;
    margin-bottom: 8px;
}

.form-control{
    border-radius: 12px;
    padding: 12px 15px;
    border: none;
    background: rgba(255,255,255,0.9);
    transition: all 0.3s ease;
}

.form-control:focus{
    background: white;
    box-shadow: 0 0 15px rgba(59,130,246,0.4);
    transform: translateY(-2px);
}

.btn-register{
    width: 100%;
    background: linear-gradient(135deg,#2563eb,#06b6d4);
    color: white;
    padding: 14px;
    border: none;
    border-radius: 12px;
    font-weight: 600;
    font-size: 16px;
    margin-top: 15px;
    transition: all 0.3s ease;
}

.btn-register:hover{
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(37,99,235,0.4);
}

input[type="file"]{
    background: rgba(255,255,255,0.9);
    border-radius: 12px;
    padding: 10px;
}

ul li a{
    padding: 10px 20px;
    background: #ef4444;
    border-radius: 8px;
    font-weight: 600;
    transition: 0.3s;
}

ul li a:hover{
    background: #dc2626;
    color: white !important;
}

@media(max-width:768px){
    .register-card{
        margin: 20px;
        padding: 25px;
    }
}
</style>
</head>

<body>


<div class="navbar-custom">
    <img src="learning.jpg" class="logo" alt="LMS Logo">
    <ul style="list-style-type:none;">
    <li><a href="logout.php" style="text-decoration:none;color:white;margin-left:1200px;">Log out</a></li>
</ul>
</div>
<div class="container">
    <div class="register-card">
        <h2>Assignment submission</h2>
<?php
session_start();
include("conn.php");

$id=$_SESSION['user_id'];

$sql="SELECT * FROM students WHERE id='$id'";
$result=mysqli_query($conn,$sql);

if(mysqli_num_rows($result)>0){
    while($row=mysqli_fetch_assoc($result)){
        $student=$row['student_id'];
    }
}

?>
        <form action="insassign.php" method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Student-id</label>
                <input type="text" class="form-control" name="id" id="id"
                     value="<?php echo $student; ?>"readonly>
            </div>

            <div class="mb-3">
                <label class="form-label">Assignment tite</label>
                <input type="text" class="form-control" name="assignment" id="assign"
                       placeholder="Enter Assignment title" required>
            </div>

                <label class="form-label">Upload assignment</label>
                <input type="file" class="form-control" name="upload" id="upload"
                       placeholder="Upload your photo" required>




            <button type="submit" name="submit" onclick="assignment()" class="btn-register" >
                Submit assignment
            </button>
        </form>
    </div>
</div>
<script>
    function assignment(){

let id=document.getElementById('assign').value.trim();
let file=document.getElementById('upload').value.trim();

if(id==""){
alert("Title cannot be empty");
return false;
}


if(file==""){
    alert("Please upload your file");
return false;
}
    }
</script>
</body>
</html>