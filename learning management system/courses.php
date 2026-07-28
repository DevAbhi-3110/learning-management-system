<html>
<head>
    <title>Courses</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f4f7fc;
        }

        .page-title{
            text-align:center;
            font-weight:700;
            margin:40px 0;
            color:#212529;
        }

        .course-card{
            border:none;
            border-radius:18px;
            overflow:hidden;
            transition:0.3s ease;
            box-shadow:0 8px 25px rgba(0,0,0,0.08);
            height:100%;
        }

        .course-card:hover{
            transform:translateY(-8px);
            box-shadow:0 15px 35px rgba(0,0,0,0.15);
        }

        .badge-custom{
            background:#0d6efd;
            color:white;
            padding:8px 12px;
            border-radius:20px;
            font-size:12px;
        }

        .course-title{
            font-size:1.3rem;
            font-weight:700;
            margin-bottom:10px;
        }

        .course-desc{
            color:#6c757d;
            font-size:0.95rem;
        }

        .info{
            font-size:14px;
            margin-bottom:8px;
            color:#495057;
        }

        .header{
    width:100%;
    display:flex;
    align-items:center;
    padding:16px 32px;
    background:rgba(13,110,253,0.9);
    backdrop-filter:blur(12px);
    -webkit-backdrop-filter:blur(12px);
    border-bottom:1px solid rgba(255,255,255,0.2);
    box-shadow:0 8px 24px rgba(0,0,0,0.12);
}

.logo{
    width:60px;
    height:60px;
    border-radius:14px;
    background:rgba(255,255,255,0.15);
    padding:6px;
}
    </style>
</head>

<body>
<div class="header" style="background-color:#0d6efd; padding: 12px 0px;width:100%;display:inline-flex;">
<img src="learning.jpg" style="width: 60px;margin-left: 30px;">
</div>

<div class="container py-5">

    <h1 class="page-title">Our Courses</h1>

    <div class="row g-4">

    <?php
    include("conn.php");

    $sql = "SELECT * FROM courses";
    $result = mysqli_query($conn,$sql);

    if($result->num_rows > 0){

        while($row = $result->fetch_assoc()){
    ?>

        <div class="col-md-6 col-lg-4">
            <div class="card course-card">
                <div class="card-body p-4">

                    <span class="badge-custom">
                        <?php echo $row['Category']; ?>
                    </span>

                    <h3 class="course-title mt-3">
                        <?php echo $row['Course_name']; ?>
                    </h3>

                    <p class="info">
                        <strong>Difficulty:</strong>
                        <?php echo $row['Difficulty']; ?>
                    </p>

                    <p class="info">
                        <strong>Duration:</strong>
                        <?php echo $row['Duration']; ?>
                    </p>

                    <p class="course-desc">
                        <?php echo $row['Description']; ?>
                    </p>       
                <div class="mt-3">
                        <a class="btn btn-primary w-100"
   href="enroll.php?Course_id=<?php echo $row['Course_id']; ?>">
   Enroll Now
</a>                    </div>
                </div>
            </div>
        </div>

    <?php
        }
    }
    ?>

    </div>

</div>

</body>
</html>