<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submitted Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow p-4">

        <h3 class="mb-3">Submitted Information</h3>

        <?php
                if($_SERVER['REQUEST_METHOD'] == "POST"){
                    $fullname = $_POST['fullname'];
                    $age = $_POST['age'];
                    $course = $_POST['course'];
                    $gender = $_POST['gender'];
                    $grade = $_POST['grade'];

                    if($course == "ACT"){
                        $tuition = 15000;
                    }elseif($course == "HM"){
                        $tuition = 20000;
                    }elseif($course == "BSOA"){
                        $tuition = 18000;
                    }

                    $age_discount = 0;
                    $grade_discount = 0;

                    if($grade >= 95){
                        $grade_discount = $tuition * 0.20;
                    }


                    if($age >= 26 || $age == 30){
                        $age_discount = $tuition * 0.05;
                    }

                    $total_discount = $grade_discount + $age_discount;
                    $final_tuition = $tuition - $total_discount;

                

                

            ?>

            

        <p><strong>Full Name:</strong> <?php echo $fullname; ?> </p>
        <p><strong>Age:</strong> <?php echo age; ?> </p>
        <p><strong>Average Grade:</strong> <?php echo $grade; ?> </p>
        <p><strong>Course:</strong> <?php echo $course; ?> T</p>
        <p><strong>Gender:</strong> <?php echo $gender; ?> </p>

        <hr><p><strong>Tuition Fee:</strong> <?php echo $tuition; ?> </p>
            
        <?php
        if($grade_discount > 0){
            echo "<p class='text-success'><strong>Grade Discount (20%):</strong> -".number_format($grade_discount, 2). </p>
        }
        
        if($age_discount > 0){
            echo "<p class='text-success'><strong>Age Discount (5%):</strong> -".number_format($age_discount, 2). </p>

        if($total_discount > 0){
            echo "<p class='text-success'><strong>Total Discount:</strong> -".number_format($total_discount, 2). </p>
        
        }else{
            echo "<p class='text-primary'><strong> NO APPLIED DISCOUNT</strong></p>"
        }


        ?>

        <h5><strong>Final Tuition Fee:</strong>  <?php echo .number_format($final_tuition, 2).; ?> </h5>       

        <?php
            }else{

                    echo "<div class='alert alert-danger'>No data received.</div>";
                    exit();

                }
        ?>
        
        <a href="registration.php" class="btn btn-secondary mt-3">Go Back</a>
    </div>
</div>

</body>
</html>