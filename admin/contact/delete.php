<?php
include('../../includes/db.php');


// Use 'delete' parameter instead of 'id'
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = (int) $_GET['delete'];

    $sql = "DELETE FROM contact_us WHERE id = ?";
    if ($stmt = mysqli_prepare($conn, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        header("Location: adminpanel.php");
        exit();
    } else {
        die("Error preparing query: " . mysqli_error($conn));
    }
} else {
    die("ID parameter is missing or invalid.");
}
?>