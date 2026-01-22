<?php
include('../../includes/db.php');
include('../../includes/navbar.php'); // admin sidebar

/* ================= ADD ARTIST ================= */
if(isset($_POST['add_artist'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $bio = mysqli_real_escape_string($conn, $_POST['bio']);

    // Image upload
    if(!empty($_FILES['image']['name'])){
        $imgName = time().'_'.$_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../../images/".$imgName);
    } else {
        $imgName = "default.jpg";
    }

    mysqli_query($conn,"INSERT INTO artist (name, bio, image) VALUES ('$name','$bio','$imgName')");
}

/* ================= UPDATE ARTIST ================= */
if(isset($_POST['update_artist'])){
    $id = $_POST['id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $bio = mysqli_real_escape_string($conn, $_POST['bio']);

    // Get old image
    $q = mysqli_query($conn,"SELECT image FROM artist WHERE id=$id");
    $d = mysqli_fetch_assoc($q);

    if(!empty($_FILES['image']['name'])){
        $imgName = time().'_'.$_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../../images/".$imgName);

        if($d['image']!='default.jpg' && file_exists("../../images/".$d['image'])){
            unlink("../../images/".$d['image']);
        }
    } else {
        $imgName = $d['image']; // keep old image
    }

    mysqli_query($conn,"UPDATE artist SET name='$name', bio='$bio', image='$imgName' WHERE id=$id");
}

/* ================= DELETE ARTIST ================= */
if(isset($_GET['delete'])){
    $id = $_GET['delete'];

    $q = mysqli_query($conn,"SELECT image FROM artist WHERE id=$id");
    $d = mysqli_fetch_assoc($q);

    if($d['image']!='default.jpg' && file_exists("../../images/".$d['image'])){
        unlink("../../images/".$d['image']);
    }

    mysqli_query($conn,"DELETE FROM artist WHERE id=$id");
}

/* ================= FETCH ARTISTS ================= */
$result = mysqli_query($conn,"SELECT * FROM artist ORDER BY id DESC");

?>
<!DOCTYPE html>
<html>
<head>
    <title>Artist Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body{background: #27163a;color:#fff;}
        .card{background:#020617;border:none}
        img{border-radius:10px;width:100px;height:100px;object-fit:cover}
    </style>
</head>
<body>
<div class="container py-4">
<h2 class="text-center mb-4">🎨 Artist Admin Panel</h2>

<!-- ADD ARTIST -->
<div class="card p-3 mb-4">
<form action=artist.php method="POST" enctype="multipart/form-data" class="row g-2">
    <input class="form-control col" name="name" placeholder="Artist Name" required>
    <textarea class="form-control col" name="bio" placeholder="Bio"></textarea>
    <input type="file" class="form-control col" name="image">
    <button class="btn btn-success col-12" name="add_artist">Add Artist</button>
</form>
</div>

<!-- ARTISTS LIST -->
<div class="row">
<?php while($row=mysqli_fetch_assoc($result)){ ?>
<div class="col-md-4 mb-4">
<div class="card p-3">
    <img src="../../images/<?php echo $row['image']; ?>" alt="Artist Image">
    <h5><?php echo $row['name']; ?></h5>
    <p><?php echo $row['bio']; ?></p>

    <!-- EDIT MODAL TRIGGER -->
    <button class="btn btn-warning btn-sm mt-2" data-bs-toggle="modal" data-bs-target="#edit<?php echo $row['id'];?>">Edit</button>

    <a href="?delete=<?php echo $row['id'];?>" class="btn btn-danger btn-sm mt-2"
       onclick="return confirm('Delete this artist?')">Delete</a>
</div>
</div>

<!-- EDIT MODAL -->
<div class="modal fade" id="edit<?php echo $row['id'];?>">
<div class="modal-dialog">
<div class="modal-content bg-dark text-white">
<form method="POST" enctype="multipart/form-data">
<div class="modal-header"><h5>Edit Artist</h5></div>
<div class="modal-body">
<input type="hidden" name="id" value="<?php echo $row['id'];?>">
<input class="form-control mb-2" name="name" value="<?php echo $row['name'];?>" required>
<textarea class="form-control mb-2" name="bio"><?php echo $row['bio'];?></textarea>
<input type="file" class="form-control mb-2" name="image">
</div>
<div class="modal-footer">
<button class="btn btn-success" name="update_artist">Update</button>
</div>
</form>
</div>
</div>
</div>

<?php } ?>
</div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
