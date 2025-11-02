<?php 

include "connect.php";

if(isset($_GET['id'])){

    $id = $_GET['id'];
    $selectStd = "SELECT * FROM students WHERE id =$id";
    $result = $con->query($selectStd);
    
    if($result->num_rows > 0){
        $student = $result->fetch_assoc();
    }
}

if($_SERVER['REQUEST_METHOD'] == "POST"){

    $data = $_POST;
    $id = $data['id'];
    $fname = $data['fname'];
    $lname = $data['lname'];
    $age = $data['age'];
    $course = $data['course'];

    $update_students = "UPDATE students SET fname='$fname', lname='$lname', age='$age', course='$course'
    WHERE id = $id";

    if($con->query($update_students)){
        header("location: view.php?message=Student Updated Successfully!");
    }
 }
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Update Student</title>
    <link rel="stylesheet" type="text/css" href="CSS/style2.css" />
</head>

<body>
    <div class="nav">
        <div class="logo">
            <img src="IMAGE/banner.png" width="100" />
        </div>
    </div>
    <div class="section">
        <form action="update.php" method="post">
            <div class="title">
                <h1>Edit Info</h1>
            </div>

            <div class="name">
                <input type="hidden" name="id" value = "<?=$student['id']?>">
                <input type="text" name="fname" value = "<?=$student['fname']?>" placeholder="Firstname" />
                <input type="text" name="lname" value = "<?=$student['lname']?>" placeholder="Lastname" />
                <input type="number" name="age" value = "<?=$student['age']?>" placeholder="Age" />
                <input type="text" name="course" value = "<?=$student['course']?>" placeholder="Course" />
            </div>

            <div class="btn">
                <button type="submit" name="submit">Update</button>
            </div>
        </form>
    </div>
</body>

</html>