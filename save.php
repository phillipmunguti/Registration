<?php 
require "db.php"; 

// 2. Read and check the form data 
$adm_no    = trim($_POST['adm_no'] ?? ""); 
$full_name = trim($_POST['full_name'] ?? ""); 
$course    = trim($_POST['course'] ?? ""); 
$phone     = trim($_POST['phone'] ?? ""); 
$email     = trim($_POST['email'] ?? ""); 

if ($adm_no === "" || $full_name === "" || $course === "") { 
    die("Admission number, name and course are required.");
} 

// 3. INSERT using a prepared statement (? = placeholder, safe from SQL injection) 
$sql  = "INSERT INTO students(adm_no, full_name, course, phone, email) VALUES(?, ?, ?, ?, ?)"; 
$stmt = mysqli_prepare($conn, $sql); 

mysqli_stmt_bind_param($stmt, "sssss", $adm_no, $full_name, $course, $phone, $email); 

try { 
    mysqli_stmt_execute($stmt); 
    echo "<h1>Saved</h1>"; 
    echo "<p>" . htmlspecialchars($full_name) . " has been registered (record ID " . mysqli_insert_id($conn) . ").</p>"; 
} catch (mysqli_sql_exception $e) { 
    // Check if the error is specifically a duplicate entry (Error code 1062)
    if ($e->getCode() === 1062) {
        echo "<h1>Not saved</h1><p>Admission number " . htmlspecialchars($adm_no) . " is already registered.</p>";
    } else {
        echo "<h1>Error</h1><p>Database error: " . htmlspecialchars($e->getMessage()) . "</p>";
    }
} 

echo "<p><a href='register.html'>Register another</a> | <a href='list.php'>View all</a></p>"; 

mysqli_stmt_close($stmt);
mysqli_close($conn); 
?>
