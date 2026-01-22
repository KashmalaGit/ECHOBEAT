<?php
include('../../includes/db.php');


if (!isset($_GET['id'])) {
    die("ID missing. Please go back and select an artist.");
}

$id = intval($_GET['id']); // security


$result = mysqli_query($conn, "SELECT * FROM artists WHERE id = $id");
if (!$result || mysqli_num_rows($result) == 0) {
    die("Artist not found.");
}

$artist = mysqli_fetch_assoc($result);


if (isset($_POST['update'])) {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $bio  = mysqli_real_escape_string($conn, $_POST['bio']);

    // If new image uploaded
    if (!empty($_FILES['image']['name'])) {

        $image = time() . "_" . $_FILES['image']['name'];
        $tmp_name = $_FILES['image']['tmp_name'];

        move_uploaded_file($tmp_name, "../../images/" . $image);

        $sql = "UPDATE artists 
                SET name='$name', bio='$bio', image='$image' 
                WHERE id=$id";
    } else {

        $sql = "UPDATE artists 
                SET name='$name', bio='$bio' 
                WHERE id=$id";
    }

    if (mysqli_query($conn, $sql)) {
        header("Location: dashboard.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Update Artist</title>

<style>
/* Body & font */
body {
    background: linear-gradient(135deg,#2b1055,#3c1b7a,#5f3dc4);
    font-family: 'Segoe UI', sans-serif;
    margin: 0;
    padding: 0;
    color: #fff;
}

/* Center wrapper */
.content-wrapper {
    padding: 50px 15px;
}

/* Card */
.card {
    background: linear-gradient(180deg,#1c0f33,#2a1550);
    border-radius: 16px;
    box-shadow: 0 15px 35px rgba(128,0,255,0.3);
    color: #fff;
    border: none;
}

/* Card header */
.card-header {
    font-size: 22px;
    font-weight: 700;
    color: #e0c7ff;
    text-align: center;
    background: linear-gradient(90deg,#7f5af0,#a78bfa);
    border-top-left-radius: 16px;
    border-top-right-radius: 16px;
    padding: 15px 0;
}

/* Card body */
.card-body {
    padding: 25px 30px;
}

/* Form labels */
.form-group label {
    font-weight: 600;
    color: #cbb6ff;
    margin-bottom: 6px;
    display: block;
}

/* Inputs & Textarea */
.form-control {
    width: 100%;
    padding: 12px 14px;
    font-size: 15px;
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

/* File input */
input[type="file"].form-control {
    background: rgba(255,255,255,0.1);
}

/* Image preview */
img {
    height: 100px;
    border-radius: 8px;
    margin-top: 10px;
    border: 2px solid #7c3aed;
}

/* Button */
button {
    padding: 12px;
    border-radius: 12px;
    background: linear-gradient(90deg,#7f5af0,#a78bfa);
    color: #fff;
    font-weight: 600;
    border: none;
    cursor: pointer;
    transition: 0.3s;
    width: 100%;
    margin-top: 15px;
}

button:hover {
    background: linear-gradient(90deg,#5b21b6,#7c3aed);
    box-shadow: 0 6px 18px rgba(167,139,250,0.35);
}

/* Responsive */
@media(max-width:576px){
    .card {
        margin: 15px;
        padding: 20px;
    }
    img {
        height: 80px;
    }
    button {
        padding: 10px;
    }
}
</style>

</head>

<body>

<div class="content-wrapper">
<div class="container-fluid">

<div class="row justify-content-center mt-5">
<div class="col-lg-6">

<div class="card shadow">
<div class="card-header text-center">
    ✏️ Update Artist
</div>

<div class="card-body">

<form method="post"
      action="update.php?id=<?= $id ?>"
      enctype="multipart/form-data">

<div class="form-group">
<label>Artist Name</label>
<input type="text"
       name="name"
       value="<?= htmlspecialchars($artist['name']) ?>"
       class="form-control"
       required>
</div>

<div class="form-group">
<label>Bio</label>
<textarea name="bio"
          class="form-control"
          rows="3"><?= htmlspecialchars($artist['bio']) ?></textarea>
</div>

<div class="form-group">
<label>Artist Image</label>
<input type="file" name="image" class="form-control">

<img src="../../images/<?= $artist['image'] ?>"
     style="height:100px;margin-top:10px;border-radius:8px;">
</div>

<button name="update"
        class="btn btn-light btn-block">
    Update Artist
</button>

</form>

</div>
</div>

</div>
</div>

</div>
</div>

<script src="../../assets/js/jquery.min.js"></script>
<script src="../../assets/js/bootstrap.min.js"></script>

</body>
</html>
