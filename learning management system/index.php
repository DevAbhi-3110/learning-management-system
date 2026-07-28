<html>
<head>
<title>Learning Management System</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: Arial, sans-serif;
}

body{
    background-image:url('learning.jpg');
    background-position:center;
    background-repeat:no-repeat;
    background-size:cover;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.overlay{
    background:rgba(0,0,0,0.6);
    padding:50px;
    border-radius:15px;
    text-align:center;
    box-shadow:0 0 20px rgba(0,0,0,0.5);
}

h1{
    color:white;
    margin-bottom:30px;
    font-size:40px;
}

.button-container{
    display:flex;
    flex-direction:column;
    gap:15px;
}

.btn{
    text-decoration:none;
    padding:15px 30px;
    font-size:18px;
    font-weight:bold;
    border:none;
    border-radius:8px;
    cursor:pointer;
    transition:0.3s ease;
    color:white;
}

.register{
    background:#28a745;
}

.student{
    background:#007bff;
}

.admin{
    background:#dc3545;
}

.btn:hover{
    transform:translateY(-3px);
    opacity:0.9;
}
</style>
</head>

<body>

<div class="overlay">
    <h1>Learning Management System</h1>

    <div class="button-container">
        <a href="register.php" class="btn register">Register a Student</a>
        <a href="slogin.php" class="btn student">Student Login</a>
        <a href="alogin.php" class="btn admin">Admin Login</a>
    </div>
</div>

</body>
</html>