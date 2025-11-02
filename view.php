<!-- php code here -->
<?php 

include "connect.php";
$search = "";
if($_SERVER['REQUEST_METHOD'] == "POST"){
    $search = $_POST['search'];
    $selectStudent = "SELECT *  
                      FROM students 
                      WHERE id 
                      LIKE '%$search%' 
                      OR fname
                      LIKE '%$search%'
                      OR lname
                      LIKE '%$search%'
                      OR age 
                      LIKE '%$search%'
                      OR course
                      LIKE '%$search%'
                      ORDER BY lname";

 } else{
    $selectStudent = "SELECT *FROM students ORDER BY lname";
    
 }
    $result = $con->query($selectStudent);
    $getStudent = $result->fetch_all(MYSQLI_ASSOC); 

?>

<!-- end php code here -->

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Student Records</title>
    <link rel="stylesheet" type="text/css" href="CSS/style.css" />
</head>

<body>
    <div class="nav">
        <div class="logo">
            <img src="IMAGE/CAMPUS.jpg" width="100" />
        </div>
    </div>

     <div class="section"> 
         <div class="title">
             <h1>Student Record
                 <Form action="view.php" method="post">
                     <span>
                         <input type="text" name="search" placeholder="Search Student" value="<?=$search?>">
                         <button type="submit">Search</button>
                     </span>
                 </Form>
                 <a href ="registration.php"><button>Add New Student</button></a>
             </h1>
         </div>
     </div> 

       
        <div class="table">
            <table>
                <thead>
                    <th>ID</th>
                    <th>FirstName</th>
                    <th>LastName</th>
                    <th>Age</th>
                    <th>Course</th>
                    <th>Action</th>
                </thead>

                <!-- php code here !!!You can delete the elements inside this comment -->
                 <?php foreach($getStudent as $student) { ?>
                <!-- put a class namely edit & delete in your buttons to access the style of the buttons -->
                <tr>
                    <td><?=$student['id']?></td>
                    <td><?=$student['fname']?></td>
                    <td><?=$student['lname']?></td>
                    <td><?=$student['age']?></td>
                    <td><?=$student['course']?></td>
                    <td>
                        <a href="update.php?id=<?=$student['id']?>" class="edit">Edit</a>
                        <a href="delete.php?id=<?=$student['id']?>" class="delete">Delete</a>
                    </td>
                </tr>
                
                 <?php }?>
                <!-- end php code here -->
            </table>
        </div>
    </div>
</body>

</html>