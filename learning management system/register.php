
<html>
<head>
<title>Register New Student</title>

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
    border-radius:10px;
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
</ul>
</div>
<div class="container">
    <div class="register-card">
        <h2>Student Registration</h2>

        <form action="ins.php" method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Roll Number</label>
                <input type="text" class="form-control" name="roll" id="roll"
                     value="<?php echo "STU".date('Ymd').rand(0000,9999) ?>"readonly>
            </div>

            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" class="form-control" name="name" id="name"
                       placeholder="Enter Full Name" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" class="form-control" name="mail" id="mail"
                       placeholder="Enter Email Address" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" class="form-control" name="pass" id="pass"
                       placeholder="Enter Password" minlength="6" required>
            </div>

                <label class="form-label">Photo</label>
                <input type="file" class="form-control" name="img" id="img"
                       placeholder="Upload your photo" required>




            <button type="submit" name="submit" onclick="submit()" class="btn-register" >
                Register Student
            </button>
        </form>
    </div>
</div>
<script>
function submit(){
let name= document.getElementById('name').value.trim();
let email=document.getElementById('mail').value.trim(); 
let pass=document.getElementById('pass').value.trim();
let img=document.getElementById('img').value.trim();


if(!/^[A-Zz-a]+([A-Zz-a]+){3,50}$/.test(name)){
alert("Name should only contain Alphabets")
return false;
}

let emailpattern = /^[A-Za-z]+[0-9]+@gmail\.com$/;

if (!emailpattern.test(email)) {
    alert("Please enter a valid email address");
}}

if(pass.length < 6){
    alert("Password must be at least 6 characters");
    return false;
}
if (pass.length<8||pass==="123456"||"12345678"||"qwerty"){
alert("Weak password!Please choose a strong password");
return false;
}

if(roll===""){
    alert("Roll number cannot be empty");
    return false;
}

if(name===""){
    alert("Name cannot be empty");
        return false;

}

if(email=""){
    alert("Email cannot be empty");
        return false;

}

if(pass===""){
    alert("Password cannot be empty");
        return false;

}

if(img===""){
    alert("Please upload your image");
        return false;

}


</script>
</body>
</html>