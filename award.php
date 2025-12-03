<?php
include("database.php");

if (isset($_POST['eno']) && isset($_POST['name']) && isset($_POST['points'])) {
    $eno = mysqli_real_escape_string($connect, $_POST['eno']);
    $name = mysqli_real_escape_string($connect, $_POST['name']);
    $pointsToAdd = intval($_POST['points']);

    // Get current total points (if any)
    $existingPoints = 0;
    $checkQuery = "SELECT points FROM cerebral_points WHERE eno = '$eno'";
    $checkResult = mysqli_query($connect, $checkQuery);
    if ($row = mysqli_fetch_assoc($checkResult)) {
        $existingPoints = intval($row['points']);
    }

    $newTotal = $existingPoints + $pointsToAdd;

    // Determine rank based on updated total
    if ($newTotal >= 801) {
        $rank = 'The Prodigy';
    } elseif ($newTotal >= 601) {
        $rank = 'Platinum';
    } elseif ($newTotal >= 401) {
        $rank = 'Gold';
    } elseif ($newTotal >= 201) {
        $rank = 'Silver';
    } else {
        $rank = 'Bronze';
    }

    // Insert new or update existing record
    $query = "INSERT INTO cerebral_points (eno, name, points, awarded_on, rank)
              VALUES ('$eno', '$name', $pointsToAdd, NOW(), '$rank')
              ON DUPLICATE KEY UPDATE 
                points = points + $pointsToAdd,
                awarded_on = NOW(),
                rank = '$rank'";

    if (mysqli_query($connect, $query)) {
        echo "success";
    } else {
        echo "error: " . mysqli_error($connect);
    }
} else {
    echo "missing parameters";
}
?>
