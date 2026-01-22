<?php
include('../../includes/db.php');


if (!isset($_GET['id'])) die("ID missing");

$id = (int)$_GET['id'];

$sql = "DELETE FROM booking_us WHERE id=?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
if(mysqli_stmt_execute($stmt)) {
    echo "<script>alert('Booking Deleted!'); window.location='booking_list.php';</script>";
} else {
    echo "Error: ".mysqli_error($conn);
}
?>
