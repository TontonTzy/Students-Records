<?php

include "connect.php";

if(isset($_GET['id'])){

    $id = $_GET['id'];
    $deleteStd = "DELETE FROM students WHERE id = $id";

    if($con->query($deleteStd)){
        header("location: view.php?message=Student Deleted Successfully!");
    }
}


?>