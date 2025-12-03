<?php
session_start();
include("database.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Raw input
    $fid  = $_POST["fid"]  ?? '';
    $pass = $_POST["pass"] ?? '';

    // Basic sanitization
    $fid  = mysqli_real_escape_string($connect, $fid);
    $pass = mysqli_real_escape_string($connect, $pass);

    // NOTE: ginamit ko pa rin yung 'facutlytable' kasi yan din gamit mo sa DB
    $sql = "SELECT * FROM facutlytable WHERE FID='" . $fid . "' AND Pass='" . $pass . "' LIMIT 1";
    $result = mysqli_query($connect, $sql);

    if ($result && $result->num_rows === 1) {

        $row = $result->fetch_assoc();

        // CLEAR ALL OLD SESSION DATA (baka galing sa student / admin)
        $_SESSION = [];

        // FACULTY SESSION
        $_SESSION["fidx"]  = $row["FID"];
        $_SESSION["fname"] = $row["FName"];
        $_SESSION["role"]  = "faculty";

        // Security: bagong session ID
        session_regenerate_id(true);

        // Redirect to faculty dashboard
        header("Location: welcomefaculty.php");
        exit();

    } else {
        echo "<h3><span style='color:red;'>Invalid Faculty ID & Password. Page will redirect to Login Page after 3 seconds.</span></h3>";
        header("refresh:3;url=facultylogin.php");
        exit();
    }

} else {
    // Kung may nag-open nito via GET, balik na lang sa login
    header("Location: facultylogin.php");
    exit();
}

// Close DB connection (optional)
if (isset($connect) && $connect instanceof mysqli) {
    $connect->close();
}
?>
