<?php
include('../../includes/db.php');
include('../../includes/navbar.php');

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $bio  = $_POST['bio'];

    $image = $_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];
    move_uploaded_file($tmp_name, "../../images/".$image);

    $sql = "INSERT INTO artists (name, image, bio)
            VALUES ('$name', '$image', '$bio')";
    mysqli_query($conn, $sql);
}

$artists = mysqli_query($conn, "SELECT * FROM artists");




?>



<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8"/>
<title>Admin | Artists</title>
<style>
/* Body & font */
body {
    background: linear-gradient(135deg,#2b1055,#3c1b7a,#5f3dc4);
    font-family: 'Segoe UI', sans-serif;
    margin:0;
    padding:0;
    color:#fff;
}

/* Cards */
.card {
    background: linear-gradient(180deg,#1c0f33,#2a1550);
    border-radius: 10px;
    box-shadow: 0 15px 35px rgba(128,0,255,0.3);
    border: none;
    margin: 70px;
    color: #fff;
    /* width: 800px; */
}

/* Card header */
.card-header {
    font-size: 20px;
    font-weight: 700;
    text-align: center;
    background: linear-gradient(90deg,#7f5af0,#a78bfa);
    padding: 12px 0;
    border-top-left-radius: 16px;
    border-top-right-radius: 16px;
    color: #fff;
}

/* Form */
.form-group label {
    font-weight: 600;
    color: #cbb6ff;
    margin-bottom: 6px;
    display: block;
}

.form-control {
    width: 100%;
    padding: 12px;
    border-radius: 10px;
    border: 1px solid #d1d5db;
    background: rgba(255,255,255,0.05);
    color: #fff;
    outline: none;
    transition: 0.3s;
}

.form-control:focus {
    border-color: #7c3aed;
    box-shadow: 0 0 0 3px rgba(124,58,237,0.15);
}

/* Buttons */
.btn {
    font-weight: 600;
    border-radius: 10px;
    transition: 0.3s;
}

.btn-light {
    background: linear-gradient(90deg,#7f5af0,#a78bfa);
    color: #fff;
}

.btn-light:hover {
    background: linear-gradient(90deg,#5b21b6,#7c3aed);
    box-shadow: 0 6px 18px rgba(167,139,250,0.35);
}

.btn-info {
    background: #3b82f6;
    color: #fff;
}

.btn-info:hover {
    background: #2563eb;
}

.btn-danger {
    background: #ef4444;
    color: #fff;
}

.btn-danger:hover {
    background: #b91c1c;
}

/* Table */
.table {
    width: 100%;
    border-collapse: collapse;
    color: #fff;
}

.table th, .table td {
    padding: 12px;
    text-align: left;
    vertical-align: middle;
}

.table th {
    background: linear-gradient(90deg,#7f5af0,#a78bfa);
    color: #fff;
}

.table tbody tr:nth-child(even) {
    background: rgba(255,255,255,0.05);
}

.table tbody tr:hover {
    background: rgba(255,255,255,0.1);
}

/* Image in table */
.table img {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 10px;
    border: 2px solid #7c3aed;
}

/* Responsive */
@media(max-width:768px){
    .card {
        margin: 20px;
        padding: 20px;
    }
    .table img {
        width: 60px;
        height: 60px;
    }
}
</style>


</head>

<body class="bg-theme bg-theme1">

<!-- ===== Topbar ===== -->
<header class="topbar-nav">
<nav class="navbar navbar-expand fixed-top">
<ul class="navbar-nav mr-auto">
<li class="nav-item">
<a class="nav-link toggle-menu"><i class="icon-menu"></i></a>
</li>
</ul>
</nav>
</header>

<!-- ===== CONTENT WRAPPER (MOST IMPORTANT) ===== -->
<div class="content-wrapper">
<div class="container-fluid">

<!-- ===== ADD ARTIST FORM ===== -->
<div class="row justify-content-center mt-5">
<div class="col-lg-6">

<div class="card">
<div class="card-header text-center">
➕ Add New Artist
</div>

<div class="card-body">

<form method="post" enctype="multipart/form-data">

<div class="form-group">
<label>Artist Name</label>
<input type="text" name="name" class="form-control" required>
</div>

<div class="form-group">
<label>Bio</label>
<textarea name="bio" class="form-control" rows="3"></textarea>
</div>

<div class="form-group">
<label>Artist Image</label>
<input type="file" name="image" class="form-control" required>
</div>

<button type="submit" name="submit" class="btn btn-light btn-block">
Add Artist
</button>
<!-- <input type="text" name="name" value="<?= $artist['name'] ?>" required>
<textarea name="bio"><?= $artist['bio'] ?></textarea>
<input type="file" name="image">
<button name="update">Update Artist</button> -->

</form>

</div>
</div>

</div>
</div>

<div class="card mt-4">
  <div class="card-header">🎤 Existing Artists</div>
  <div class="card-body">
    <table class="table table-striped table-bordered">
      <thead>
        <tr>
          <th>Image</th>
          <th>Name</th>
          <th>Bio</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = mysqli_fetch_assoc($artists)){ ?>
        <tr>
          <td>
            <img src="../../images/<?php echo $row['image']; ?>" 
                 alt="<?php echo $row['name']; ?>" 
                 style="width:80px; height:80px; object-fit:cover;">
          </td>
          <td><?php echo $row['name']; ?></td>
          <td><?php echo $row['bio']; ?></td>
          <td>
            <a href="update.php?id=<?php echo $row['id']; ?>" 
               class="btn btn-sm btn-info">Edit</a>
            <a href="delete.php?id=<?php echo $row['id']; ?>" 
               class="btn btn-sm btn-danger" 
               onclick="return confirm('Delete this artist?')">Delete</a>
          </td>
        </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</div>


<script src="../../assets/js/jquery.min.js"></script>
<script src="../../assets/js/bootstrap.min.js"></script>

</body>
</html>
