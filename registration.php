<?php 
 include "connect.php";

 if($_SERVER['REQUEST_METHOD'] == "POST"){

    $data = $_POST;
    $fname = $data['fname'];
    $lname = $data['lname'];
    $age = $data['age'];
    $course = $data['course'];

    $insert_students = "INSERT INTO students(fname, lname, age, course)
    VAlUE('$fname', '$lname', '$age', '$course')";

    if($con->query($insert_students)){
        header("location: view.php?message=Student Added Successfully!");
    }
 }
 
 
 ?>


<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Registration Form</title>
    <link rel="stylesheet" type="text/css" href="CSS/style2.css" />
</head>

<body>
    <div class="nav">
        <div class="logo">
            <img src="IMAGE/CAMPUS.jpg" width="100" />
        </div>
    </div>
    <div class="section">
        <form action="registration.php" method="post">
            <div class="title">
                <h1>Register Here</h1>
            </div>

            <div class="name">
                <input type="text" name="fname" placeholder="Firstname" required >
                <input type="text" name="lname" placeholder="Lastname" required >
                <input type="number" name="age" placeholder="Age" required >
                <input type="text" name="course" placeholder="Course" required >
            </div>

            <div class="btn">
                <span><button type="submit" name="submit">Register</button>

                <a href="view.php"><button>View Records</button></a></span>
            </div>
        </form>
    </div>
</body>

</html>