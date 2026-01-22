<?php
include('../../includes/db.php');

if (!isset($_GET['id'])) {
    die("ID missing");
}

$id = (int)$_GET['id'];

// Fetch booking
$sql = "SELECT * FROM booking_us WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) != 1) {
    die("Booking not found");
}

$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Booking</title>
  <style>
body {
    background: linear-gradient(135deg,#2b1055,#3c1b7a,#5f3dc4);
    font-family: 'Segoe UI', sans-serif;
    margin:0;
    padding:0;
    color:#fff;
}

/* Wrapper Card */
.view-wrapper {
    max-width: 600px;
    margin: 60px auto;
    background: linear-gradient(180deg,#1c0f33,#2a1550);
    padding: 35px;
    border-radius: 16px;
    box-shadow: 0 20px 45px rgba(128,0,255,0.35);
}

/* Heading */
.view-wrapper h2 {
    text-align: center;
    margin-bottom: 30px;
    font-size: 28px;
    font-weight: 700;
    color: #e0c7ff;
}

/* Detail Rows */
.detail {
    display: flex;
    justify-content: space-between;
    padding: 12px 0;
    border-bottom: 1px solid rgba(127,90,240,0.3);
}

.detail strong {
    color: #cdbfff;
}

.detail span {
    color: #fff;
    font-weight: 500;
}

/* Actions Buttons */
.actions {
    margin-top: 30px;
    text-align: center;
}

.actions .btn {
    padding: 10px 22px;
    border-radius: 30px;
    text-decoration: none;
    color: #fff;
    margin: 0 6px;
    font-weight: 600;
    transition: 0.3s ease;
}

/* Edit Button */
.btn-edit {
    background: linear-gradient(90deg,#3b82f6,#2563eb);
}

.btn-edit:hover {
    background: linear-gradient(90deg,#2563eb,#1d4ed8);
    box-shadow: 0 6px 15px rgba(59,130,246,0.4);
}

/* Delete Button */
.btn-delete {
    background: linear-gradient(90deg,#ef4444,#b91c1c);
}

.btn-delete:hover {
    background: linear-gradient(90deg,#b91c1c,#991b1b);
    box-shadow: 0 6px 15px rgba(239,68,68,0.4);
}

/* Back Button */
.btn-back {
    background: linear-gradient(90deg,#7f5af0,#a78bfa);
}

.btn-back:hover {
    background: linear-gradient(90deg,#5b21b6,#7c3aed);
    box-shadow: 0 6px 15px rgba(167,139,250,0.4);
}

/* Responsive */
@media(max-width:768px){
    .view-wrapper {
        margin: 30px 15px;
        padding: 25px;
    }
    .detail {
        flex-direction: column;
        padding: 8px 0;
    }
    .detail span, .detail strong {
        margin-bottom: 6px;
    }
    .actions .btn {
        display: block;
        width: 100%;
        margin-bottom: 10px;
    }
}
</style>
</head>
<body>

<div class="view-wrapper">
    <h2>Booking Details</h2>

    <div class="detail">
        <strong>ID</strong>
        <span><?= $row['id'] ?></span>
    </div>

    <div class="detail">
        <strong>Name</strong>
        <span><?= htmlspecialchars($row['name']) ?></span>
    </div>

    <div class="detail">
        <strong>Email</strong>
        <span><?= htmlspecialchars($row['email']) ?></span>
    </div>

    <div class="detail">
        <strong>Date</strong>
        <span><?= $row['booking_date'] ?></span>
    </div>

    <div class="detail">
        <strong>Time</strong>
        <span><?= $row['booking_time'] ?></span>
    </div>

    <div class="detail">
        <strong>Event Type</strong>
        <span><?= htmlspecialchars($row['event_type']) ?></span>
    </div>

    <div class="actions">
        <a href="booking_edit.php?id=<?= $row['id'] ?>" class="btn btn-edit">Edit</a>
        <a href="booking_delete.php?id=<?= $row['id'] ?>" 
           class="btn btn-delete"
           onclick="return confirm('Are you sure?')">Delete</a>
        <a href="booking_list.php" class="btn btn-back">Back</a>
    </div>
</div>

</body>
</html>
