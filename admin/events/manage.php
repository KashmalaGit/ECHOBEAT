<?php
include('../../includes/db.php');
include('../../includes/navbar.php');


$result = mysqli_query($conn, "SELECT * FROM events ORDER BY event_date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Events</title>

<style>
table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}
th, td{
    border:1px solid #f9f8fa;
    color: #dededf;
    padding:10px;
    text-align:left;
}
th{
    background:  #200f2c;;
}
img{
    border-radius:5px;
}
.add-btn{
    display:inline-block;
    padding:10px 15px;
    background:#28a745;
    color:#fff;
    text-decoration:none;
    margin-bottom:15px;
    border-radius:5px;
}
.add-btn:hover{
    background:#218838;
}

/* Body & font */
body {
    background: linear-gradient(135deg,#2b1055,#3c1b7a,#5f3dc4);
    font-family: 'Segoe UI', sans-serif;
    margin:0;
    padding:0;
    color:#fff;
}

/* Wrapper Card */
.events-wrapper {
    max-width: 1000px;
    margin: 50px auto;
    background: linear-gradient(180deg,#1c0f33,#2a1550);
    padding: 30px 40px;
    border-radius: 16px;
    box-shadow: 0 20px 45px rgba(128,0,255,0.35);
}

/* Heading */
.events-wrapper h2 {
    text-align: center;
    font-size: 28px;
    margin-bottom: 20px;
    font-weight: 700;
    color: #e0c7ff;
}

/* Add New Event Button */
.add-btn {
    display: inline-block;
    padding: 10px 20px;
    background: linear-gradient(90deg,#7f5af0,#a78bfa);
    color: #fff;
    text-decoration: none;
    border-radius: 10px;
    font-weight: 600;
    margin-bottom: 20px;
    transition: 0.3s;
}

.add-btn:hover {
    background: linear-gradient(90deg,#5b21b6,#7c3aed);
    box-shadow: 0 6px 15px rgba(167,139,250,0.4);
}

/* Table Styling */
.events-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 15px;
}

.events-table th {
    background:  #351749;
    color: #351749;
    padding: 12px;
    text-align: left;
    border-radius: 8px;
}

.events-table td {
    padding: 12px;
    border-bottom: 1px solid rgba(255,255,255,0.1);
    color: #fff;
}

/* Table Images */
.events-table img {
    border-radius: 8px;
}

/* Action Buttons */
.events-table a {
    text-decoration: none;
    padding: 6px 12px;
    border-radius: 6px;
    color: #fff;
    margin-right: 5px;
    font-weight: 500;
    transition: 0.3s;
}

.events-table a[href*="edit"] {
    background: #3b82f6;
}

.events-table a[href*="edit"]:hover {
    background: #2563eb;
}

.events-table a[href*="delete"] {
    background: #ef4444;
}

.events-table a[href*="delete"]:hover {
    background: #b91c1c;
}

/* Alternate Row Colors */
.events-table tbody tr:nth-child(even) {
    background: rgba(255,255,255,0.05);
}

/* Hover Effect */
.events-table tbody tr:hover {
    background: rgba(255,255,255,0.1);
}

/* Responsive */
@media(max-width:768px){
    .events-wrapper {
        margin: 30px 15px;
        padding: 25px;
    }

    .events-table thead {
        display: none;
    }

    .events-table, 
    .events-table tbody, 
    .events-table tr, 
    .events-table td {
        display: block;
        width: 100%;
    }

    .events-table tr {
        margin-bottom: 15px;
        border-bottom: 2px solid rgba(255,255,255,0.1);
    }

    .events-table td {
        text-align: right;
        padding-left: 50%;
        position: relative;
    }

    .events-table td::before {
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

<h2>Manage Events</h2>

<a href="add.php" class="add-btn">+ Add New Event</a>

<table>
<tr>
  <th>Artist</th>
  <th>Date</th>
  <th>Venue</th>
  <th>Image</th>
  <th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>
<tr>
  <td><?= $row['artist']; ?></td>
  <td><?= date('d M Y', strtotime($row['event_date'])); ?></td>
  <td><?= $row['venue']; ?></td>
  <td>
    <img src="../../images/<?= $row['image']; ?>" width="70">
  </td>
  <td>
    <a href="edit.php?id=<?= $row['id']; ?>">Edit</a> |
    <a href="delete.php?id=<?= $row['id']; ?>"
       onclick="return confirm('Delete this event?')">
       Delete
    </a>
  </td>
</tr>
<?php } ?>

</table>

</body>
</html>
