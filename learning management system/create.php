<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Create Courses</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

<style>
    body{
        background: linear-gradient(135deg, #667eea, #764ba2);
        min-height: 100vh;
        margin:0px;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        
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
.header ul{
    list-style:none;
    display:flex;
    margin:0;
    padding-left:300px;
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


    .course-card{
           width: 100%;
    max-width: 700px;
    margin: 40px auto 30px;
    background: rgba(255,255,255,0.95);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    padding: 35px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.15);

    }

    .course-card h2{
        text-align: center;
        margin-bottom: 30px;
        color: #4a4a4a;
        font-weight: 700;
    }

    .form-label{
        font-weight: 600;
        color: #444;
        margin-bottom: 6px;
    }

    .form-control,
    .form-select{
        border-radius: 12px;
        padding: 12px;
        border: 1px solid #dcdcdc;
        transition: all 0.3s ease;
    }

    .form-control:focus,
    .form-select:focus{
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102,126,234,0.25);
    }

    .btn-create{
        width: 100%;
        background: linear-gradient(135deg, #667eea, #764ba2);
        border: none;
        color: white;
        padding: 12px;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 600;
        margin-top: 20px;
        transition: 0.3s;
    }

    .btn-create:hover{
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(102,126,234,0.4);
    }

    .readonly-field{
        background-color: #f8f9fa;
        font-weight: 600;
    }
    @media(max-width:992px){
.header ul{
        flex-wrap:wrap;
        justify-content:center;
    }
    }
</style>

</head>
<body>
    <div class="header" style="background-color:#0d6efd; padding: 12px 0px;width:100%;display:inline-flex;">
<img src="learning.jpg" style="width: 60px;margin-left: 30px;">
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


<div class="course-card">
    <h2>Create New Course</h2>

    <form method="post" action="inscourse.php">

        <div class="mb-3">
            <label class="form-label">Course ID</label>
            <input type="text"
                   name="id"
                   class="form-control readonly-field"
                   value="<?php echo 'CO'.rand(0000,9999); ?>"
                   readonly>
        </div>

        <div class="mb-3">
            <label class="form-label">Course Title</label>
            <input type="text"
                    name="title"
                    id="title"
                   class="form-control"
                   placeholder="Enter course title">
        </div>

        <div class="mb-3">
            <label class="form-label">Course Difficulty</label>
            <select name="difficulty" class="form-select" id="difficulty">
                <option value="Beginner">Beginner</option>
                <option value="Intermediate">Intermediate</option>
                <option value="Advanced">Advanced</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Course Category</label>
            <input type="text"
                   name="category"
                   id="category"
                   class="form-control"
                   placeholder="Enter course category">
        </div>

        <div class="mb-3">
            <label class="form-label">Course Description</label>
            <textarea name="description"
            id="description"
                      class="form-control"
                      rows="4"
                      placeholder="Enter course description"></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Course Duration</label>
            <input type="text"
                   name="duration"
                   id="duration"
                   class="form-control"
                   placeholder="Enter duration">
        </div>

        <button type="submit" onclick="create()" class="btn btn-create">
            Create Course
        </button>

    </form>
</div>
<script>
function create(){

let title=document.getElementById('title').value.trim();
let difficulty=document.getElementById('difficulty').value.trim();
let category=document.getElementById('category').value.trim();
let description=document.getElementById('description').value.trim();
let duration=document.getElementById('duration').value.trim();

if(title==""){
alert("Please enter title");
return false;
}

if(difficulty==""){
alert("Please enter difficulty");
return false;
}
 
if(category==""){
alert("Please enter category");
return false;
}

if(description==""){
alert("Please enter category");
return false;
}

if(duration==""){
alert("Please enter duration");
return false;
}
}
</script>
</body>
</html>