<?php
include('../../includes/db.php');

/* 1️⃣ ID check */
if(!isset($_GET['id'])){
    die("Event ID missing");
}

$id = intval($_GET['id']); // extra safety

/* 2️⃣ Get image name */
$result = mysqli_query($conn, "SELECT image FROM events WHERE id=$id");
$data = mysqli_fetch_assoc($result);

/* 3️⃣ Delete image if exists */
if(!empty($data['image']) && file_exists("../../images/".$data['image'])){
    unlink("../../images/".$data['image']);
}

/* 4️⃣ Delete event */
mysqli_query($conn, "DELETE FROM events WHERE id=$id");

/*  Redirect */
header("Location: manage.php");
exit;
