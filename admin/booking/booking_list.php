<?php
include('../../includes/db.php');
include('../../includes/navbar.php');

$sql = "SELECT * FROM booking_us ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Bookings List</title>
  <style>
/* Body */
body {
    background: linear-gradient(135deg,#2b1055,#3c1b7a,#5f3dc4);
    font-family: 'Segoe UI', sans-serif;
    margin:0;
    padding:0;
    color:#fff;
}

/* Wrapper Card */
.bookings-wrapper {
    max-width: 1000px;
    margin: 50px auto;
    background: #1c0f33;
    padding: 30px 40px;
    border-radius: 16px;
    box-shadow: 0 20px 45px rgba(128,0,255,0.35);
}

/* Heading */
.bookings-wrapper h2 {
    font-size: 28px;
    font-weight: 700;
    text-align: center;
    margin-bottom: 25px;
    color: #e0c7ff;
}

/* Add Button */
.bookings-wrapper .btn-primary {
    display: inline-block;
    margin-bottom: 20px;
    padding: 10px 22px;
    background: linear-gradient(90deg,#7f5af0,#a78bfa);
    color: #fff;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 600;
    transition: 0.3s;
}

.bookings-wrapper .btn-primary:hover {
    background: linear-gradient(90deg,#5b21b6,#7c3aed);
}

/* Table */
.bookings-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 15px;
}

/* Table Head */
.bookings-table thead th {
    background: linear-gradient(90deg,#7f5af0,#a78bfa);
    color: #fff;
    padding: 12px;
    text-align: left;
}

/* Table Body */
.bookings-table tbody td {
    padding: 12px;
    border-bottom: 1px solid #3a2468;
    color: #fff;
}

/* Alternate Row Colors */
.bookings-table tbody tr:nth-child(even) {
    background: #2a1550;
}

/* Hover Effect */
.bookings-table tbody tr:hover {
    background: rgba(127,90,240,0.2);
}

/* Action Buttons */
.edit, .delete {
    padding: 6px 12px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    margin-right: 5px;
    transition: 0.3s;
    color:#fff;
}

.edit {
    background: #3b82f6;
}

.edit:hover {
    background: #2563eb;
}

.delete {
    background: #ef4444;
}

.delete:hover {
    background: #b91c1c;
}

/* View Button */
.bookings-table .view {
    background: #10b981;
}

.bookings-table .view:hover {
    background: #047857;
}

/* Responsive */
@media (max-width: 768px) {
    .bookings-wrapper {
        margin: 20px 15px;
        padding: 20px;
    }

    .bookings-table thead {
        display: none;
    }

    .bookings-table, 
    .bookings-table tbody, 
    .bookings-table tr, 
    .bookings-table td {
        display: block;
        width: 100%;
    }

    .bookings-table tr {
        margin-bottom: 15px;
        border-bottom: 2px solid rgba(255,255,255,0.1);
    }

    .bookings-table td {
        text-align: right;
        padding-left: 50%;
        position: relative;
    }

    .bookings-table td::before {
        content: attr(data-label);
        position: absolute;
        left: 15px;
        width: 45%;
        text-align: left;
        font-weight: 600;
        color: #cbb6ff;
    }
}
</style>

   
</head>
<body>
    <div class="bookings-wrapper">
    <h2>Bookings List</h2>
    <a href="booking.php" class="btn btn-primary">Add New Booking</a>

    <table class="bookings-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Date</th>
                <th>Time</th>
                <th>Event Type</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= $row['booking_date'] ?></td>
                <td><?= $row['booking_time'] ?></td>
                <td><?= htmlspecialchars($row['event_type']) ?></td>
                <td>
                    <a href="booking_edit.php?id=<?= $row['id'] ?>" class="edit">Edit</a>
                    <a href="booking_delete.php?id=<?= $row['id'] ?>" class="delete" onclick="return confirm('Are you sure?')">Delete</a>
                    <a href="booking_view.php?id=<?= $row['id'] ?>" class="edit" style="background:#10b981;">View</a>

                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
