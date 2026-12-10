<?php
require "db.php";
$result = mysqli_query($conn,"SELECT adm_no,full_name,course FROM students ORDER BY full_name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registered Students</title>
</head>
<body>
    <h1>Registered Students(<?php echo mysqli_num_rows($result); ?>)</h1>
    <ol>
        <?php
        while($row=mysqli_fetch_assoc($result)){    //one row at a time
            echo "<li>".htmlspecialchars($row['adm_no'])." - ".htmlspecialchars($row['full_name'])." - ".htmlspecialchars($row['course'])."</li>\n";}
mysqli_close($conn);
?>
  </ol>
  <p><a href="register.html">Register a student</a></p>  
   
</body>
</html>