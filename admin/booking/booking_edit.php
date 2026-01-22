<?php
include('../../includes/db.php');


if (!isset($_GET['id'])) {
    die("ID missing");
}

$id = (int)$_GET['id'];

// Fetch existing data
$sql = "SELECT * FROM booking_us WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
if(mysqli_num_rows($result) != 1) die("Booking not found");

$row = mysqli_fetch_assoc($result);

// Update logic
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $date = $_POST['date'];
    $time = $_POST['time'];
    $event = $_POST['events'];

    $sql = "UPDATE booking_us SET name=?, email=?, booking_date=?, booking_time=?, event_type=? WHERE id=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssssi", $name, $email, $date, $time, $event, $id);
    if(mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Booking Updated!'); window.location='booking_list.php';</script>";
    } else {
        echo "Error: ".mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
   <style>
body {
    background: linear-gradient(135deg,#2b1055,#4b2b7f,#6a4bc4);
    font-family: 'Segoe UI', sans-serif;
    margin: 0;
    padding: 0;
    color: #fff;
}

/* Form Card */
.edit-booking-wrapper {
    max-width: 700px;
    margin: 60px auto;
    background: linear-gradient(180deg,#1c0f33,#2a1550);
    padding: 40px;
    border-radius: 16px;
    box-shadow: 0 20px 45px rgba(128,0,255,0.35);
}

/* Heading */
.edit-booking-wrapper h2 {
    text-align: center;
    margin-bottom: 30px;
    font-size: 28px;
    font-weight: 700;
    color: #e0c7ff;
}

/* Form Groups */
.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    font-weight: 600;
    margin-bottom: 6px;
    color: #d5c6ff;
}

/* Inputs and Select */
.form-control {
    width: 100%;
    padding: 12px 14px;
    font-size: 16px;
    border-radius: 10px;
    border: 1px solid #7f5af0;
    background: #2c1c52;
    color: #fff;
    transition: 0.3s;
}

.form-control:focus {
    border-color: #a78bfa;
    box-shadow: 0 0 0 3px rgba(167,139,250,0.25);
    outline: none;
}

/* Buttons */
.form-actions {
    margin-top: 30px;
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
}

.form-actions .btn {
    padding: 10px 26px;
    border-radius: 30px;
    font-weight: 600;
    text-decoration: none;
    border: none;
    cursor: pointer;
    flex: 1;
    text-align: center;
    transition: 0.3s ease;
}

/* Primary Button */
.btn-primary {
    background: linear-gradient(90deg,#7f5af0,#a78bfa);
    color: #fff;
}

.btn-primary:hover {
    background: linear-gradient(90deg,#5b21b6,#7c3aed);
    box-shadow: 0 8px 18px rgba(167,139,250,0.5);
}

/* Secondary Button */
.btn-secondary {
    background: #6b21a8;
    color: #fff;
}

.btn-secondary:hover {
    background: #4c0f7b;
    box-shadow: 0 6px 15px rgba(124,58,237,0.4);
}

/* Responsive */
@media (max-width: 768px) {
    .edit-booking-wrapper {
        margin: 30px 15px;
        padding: 30px;
    }

    .form-actions {
        flex-direction: column;
    }

    .form-actions .btn {
        width: 100%;
    }
}
</style>
</head>
<body>
    
</body>
</html>

<div class="edit-booking-wrapper">
    <form method="POST" action="booking_edit.php">
        <h2>Edit Booking</h2>

        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="name" value="<?= htmlspecialchars($row['name']) ?>" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" value="<?= htmlspecialchars($row['email']) ?>" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Date</label>
            <input type="date" name="date" value="<?= $row['booking_date'] ?>" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Time</label>
            <input type="time" name="time" value="<?= $row['booking_time'] ?>" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Booking Type</label>
            <select name="events" class="form-control" required>
                <option <?= $row['event_type']=="Live Performance"?"selected":"" ?>>Live Performance</option>
                <option <?= $row['event_type']=="Concert"?"selected":"" ?>>Concert</option>
                <option <?= $row['event_type']=="Private Event"?"selected":"" ?>>Private Event</option>
                <option <?= $row['event_type']=="Corporate Event"?"selected":"" ?>>Corporate Event</option>
                <option <?= $row['event_type']=="Original Music Showcase"?"selected":"" ?>>Original Music Showcase</option>
                <option <?= $row['event_type']=="Band Performance"?"selected":"" ?>>Band Performance</option>
            </select>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Update Booking</button>
            <a href="booking_list.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
