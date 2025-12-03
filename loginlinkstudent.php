<?php
session_start();
include("database.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Get raw input
    $x = $_POST["sid"] ?? '';
    $y = $_POST["pass"] ?? '';

    // Basic sanitization (optional but better than nothing)
    $x = mysqli_real_escape_string($connect, $x);
    $y = mysqli_real_escape_string($connect, $y);

    // Check credentials
    $sql = "SELECT * FROM studenttable WHERE Eid='" . $x . "' AND Pass='" . $y . "' LIMIT 1";
    $result = mysqli_query($connect, $sql);

    if ($result && $result->num_rows === 1) {

        $row = $result->fetch_assoc();

        // CLEAR ALL OLD SESSION DATA (baka may naiwan na faculty/admin)
        $_SESSION = [];

        // SET STUDENT SESSION
        $_SESSION["sidx"]  = $row["Eid"];
        $_SESSION["fname"] = $row["FName"];
        $_SESSION["lname"] = $row["LName"];
        $_SESSION["seno"]  = $row["Eno"];
        $_SESSION["role"]  = "student";

        // Regenerate session ID for security
        session_regenerate_id(true);

        // Redirect to student dashboard
        header("Location: welcomestudent.php");
        exit();

    } else {
        // Invalid login
        echo "<h3><span style='color:red;'>Invalid Student ID & Password. Page will redirect to Login Page after 3 seconds.</span></h3>";
        header("refresh:3;url=studentlogin.php");
        exit();
    }

} else {
    // If someone accesses this file directly (GET), balik sa login page
    header("Location: studentlogin.php");
    exit();
}

// Close DB connection
$connect->close();
?>
