<?php
include('../../includes/db.php');
include('../../includes/navbar.php');
$query = 'SELECT * FROM contact_us';
$result = mysqli_query($conn, $query);
?>


<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
   <!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Panel - Contact Management</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
/* ===== BODY & BACKGROUND ===== */
body {
    background: linear-gradient(135deg,#3b0c55,#5f1b7a,#7c3aed);
    font-family: 'Segoe UI', sans-serif;
    color: #fff;
    margin: 0;
    padding: 0;
    min-height: 100vh;
}

/* ===== HEADER CARD ===== */
.admin-header {
    max-width: 1100px;
    margin: 40px auto;
    background: rgba(28,15,51,0.9);
    padding: 25px 30px;
    border-radius: 16px;
    box-shadow: 0 20px 45px rgba(0,0,0,0.5);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.admin-header h2 {
    margin: 0;
    font-size: 26px;
    font-weight: 700;
    color: #e0d9ff;
}

/* ===== ACTION BUTTONS ===== */
.admin-actions {
    display: flex;
    gap: 12px;
}

.admin-actions .btn {
    text-decoration: none;
    padding: 10px 22px;
    border-radius: 30px;
    font-weight: 600;
    font-size: 14px;
    transition: 0.3s;
    color: #fff;
}

/* Add Button */
.admin-actions .add {
    background: #a855f7;
}

.admin-actions .add:hover {
    background: #7c3aed;
    box-shadow: 0 8px 18px rgba(124,58,237,0.4);
}

/* Logout Button */
.admin-actions .logout {
    background: #ef4444;
}

.admin-actions .logout:hover {
    background: #b91c1c;
    box-shadow: 0 8px 18px rgba(239,68,68,0.4);
}

/* ===== TABLE CARD ===== */
.card {
    background: rgba(28,15,51,0.85);
    border-radius: 16px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.5);
    border: none;
    margin-top: 30px;
}

.card-body {
    padding: 20px;
}

/* ===== TABLE ===== */
table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    color: #fff;
}

thead th {
    background: #5f1b7a;
    color: #fff;
    text-align: center;
    padding: 12px;
    border-radius: 8px 8px 0 0;
}

tbody td {
    background: rgba(76,29,149,0.6);
    padding: 10px;
    text-align: center;
}

tbody tr:hover td {
    background: rgba(124,58,237,0.5);
    transition: 0.3s;
}


table .btn {
    font-size: 13px;
    padding: 5px 12px;
    border-radius: 8px;
}

table .btn-primary {
    background: #a855f7;
    border: none;
}

table .btn-primary:hover {
    background: #7c3aed;
    box-shadow: 0 5px 12px rgba(124,58,237,0.3);
}

table .btn-danger {
    background: #ef4444;
    border: none;
}

table .btn-danger:hover {
    background: #b91c1c;
    box-shadow: 0 5px 12px rgba(239,68,68,0.3);
}

/* ===== RESPONSIVE ===== */
@media (max-width: 992px) {
    .admin-header {
        flex-direction: column;
        gap: 15px;
        text-align: center;
    }

    table tbody td {
        font-size: 14px;
        padding: 8px;
    }

    table thead th {
        font-size: 14px;
        padding: 10px;
    }
}


</style>
</head>
<body class="bg-light">
    <div class="container mt-4">
        <div class="admin-header">
    <h2>Contact Us Management</h2>

    <div class="admin-actions">
        <a href="create.php" class="btn add">➕ Add User</a>
        <a href="logout.php" class="btn logout">🚪 Logout</a>
    </div>
</div>


<!-- <h2 class="text-center mb-4">CONTACT US MANAGMENT</h2>
<div class="text-end mb-3">
<a href="create.php">Add User</a> | 
<a href="logout.php">Logout</a>
</div> -->
<div class="card shadow">
    <div class="card-body">
<table class="table table-boardered text-center align-middle">
<tr>
    <th>ID</th>
    <th>FirstName</th>
    <th>LastName</th>
    <th>Email</th>
    <th>Phone </th>
    <th>Message</th>
    <th>Action</tth>
</tr>
<tbody>

<?php while ($row = mysqli_fetch_assoc($result)){ ?>
<tr>
    <td><?=$row['id'];?></td>
    <td><?= htmlspecialchars($row['first name']); ?></td>
     <td><?= htmlspecialchars($row['last name']); ?></td>
    <td><?= htmlspecialchars($row['email']); ?></td>
   <td><?= htmlspecialchars($row['phone']); ?></td>
   <td><?= htmlspecialchars($row['message']); ?></td>  
    <td>
        <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-primary btn-sm">Edit</a> |
        <a href="delete.php?delete=<?= $row['id']; ?>" class="btn btn-danger btn-sm"
           onclick="return confirm('Delete users?')">Delete</a>
        <a href="view.php?id=<?= $row['id']; ?>" class="btn btn-primary btn-sm">View</a> |

    </td>
</tr>
<?php  } ?>
</tbody>
</table>
    </div>
</div>
</div>
</body>
</html>

