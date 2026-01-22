<?php
include('../../includes/db.php');
include('../../includes/navbar.php');

$categories = ['Music','Sad','Romantic','Pop'];

// File paths
$video_dir = "../../videos/";
$thumb_dir = "../../thumbnails/";

// URL paths for browser
$video_url_path = "../../videos/";  // FIXED: Changed from "../videos/"
$thumb_url_path = "../../thumbnails/"; // FIXED: Changed from "../thumbnails/"

if (!file_exists($video_dir)) mkdir($video_dir, 0777, true);
if (!file_exists($thumb_dir)) mkdir($thumb_dir, 0777, true);

/* ================= ADD ================= */
if(isset($_POST['upload'])){
    $title    = mysqli_real_escape_string($conn,$_POST['title']);
    $artist   = mysqli_real_escape_string($conn,$_POST['artist']);
    $category = mysqli_real_escape_string($conn,$_POST['category']);
    $status   = $_POST['status'];
    
    // video upload
    if(isset($_FILES['video']) && $_FILES['video']['error'] == 0){
        $video_ext = pathinfo($_FILES['video']['name'], PATHINFO_EXTENSION);
        $videoName = time().'_'.uniqid().'.'.$video_ext;
        $video_path = $video_dir . $videoName;
        
        $allowed_video = ['mp4', 'avi', 'mov', 'wmv', 'flv', 'webm'];
        
        if(in_array(strtolower($video_ext), $allowed_video)){
            if(move_uploaded_file($_FILES['video']['tmp_name'], $video_path)){
                // Success
            } else {
                echo "<script>alert('Video upload failed!');</script>";
                $videoName = "";
            }
        } else {
            echo "<script>alert('Invalid video format!');</script>";
            $videoName = "";
        }
    }
    
    // thumbnail upload
    $thumbName = "default.jpg";
    if(isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] == 0){
        $thumb_ext = pathinfo($_FILES['thumbnail']['name'], PATHINFO_EXTENSION);
        $thumbName = time().'_'.uniqid().'.'.$thumb_ext;
        $thumb_path = $thumb_dir . $thumbName;
        
        $allowed_image = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if(in_array(strtolower($thumb_ext), $allowed_image)){
            if(!move_uploaded_file($_FILES['thumbnail']['tmp_name'], $thumb_path)){
                $thumbName = "default.jpg";
            }
        } else {
            $thumbName = "default.jpg";
        }
    }
    
    if(!empty($videoName)){
        mysqli_query($conn,"INSERT INTO videos
        (title,artist,category,video_file,thumbnail,status)
        VALUES('$title','$artist','$category','$videoName','$thumbName','$status')");
        echo "<script>alert('Video uploaded successfully!');</script>";
        echo "<script>location.reload();</script>";
    }
}

/* ================= UPDATE ================= */
if(isset($_POST['update'])){
    $id       = $_POST['id'];
    $title    = mysqli_real_escape_string($conn,$_POST['title']);
    $artist   = mysqli_real_escape_string($conn,$_POST['artist']);
    $category = mysqli_real_escape_string($conn,$_POST['category']);
    $status   = $_POST['status'];

    $oldQ = mysqli_query($conn,"SELECT video_file,thumbnail FROM videos WHERE id=$id");
    $old  = mysqli_fetch_assoc($oldQ);

    $videoName = $old['video_file'];
    $thumbName = $old['thumbnail'];

    // video update
    if(isset($_FILES['video']) && $_FILES['video']['error'] == 0 && $_FILES['video']['size'] > 0){
        $video_ext = pathinfo($_FILES['video']['name'], PATHINFO_EXTENSION);
        $newVideoName = time().'_'.uniqid().'.'.$video_ext;
        $video_path = $video_dir . $newVideoName;
        
        $allowed_video = ['mp4', 'avi', 'mov', 'wmv', 'flv', 'webm'];
        
        if(in_array(strtolower($video_ext), $allowed_video)){
            if(move_uploaded_file($_FILES['video']['tmp_name'], $video_path)){
                $old_video_path = $video_dir . $old['video_file'];
                if($old['video_file'] != "" && file_exists($old_video_path)){
                    unlink($old_video_path);
                }
                $videoName = $newVideoName;
            }
        }
    }

    // thumbnail update
    if(isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] == 0 && $_FILES['thumbnail']['size'] > 0){
        $thumb_ext = pathinfo($_FILES['thumbnail']['name'], PATHINFO_EXTENSION);
        $newThumbName = time().'_'.uniqid().'.'.$thumb_ext;
        $thumb_path = $thumb_dir . $newThumbName;
        
        $allowed_image = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if(in_array(strtolower($thumb_ext), $allowed_image)){
            if(move_uploaded_file($_FILES['thumbnail']['tmp_name'], $thumb_path)){
                $old_thumb_path = $thumb_dir . $old['thumbnail'];
                if($old['thumbnail'] != 'default.jpg' && file_exists($old_thumb_path)){
                    unlink($old_thumb_path);
                }
                $thumbName = $newThumbName;
            }
        }
    }

    mysqli_query($conn,"UPDATE videos SET
        title='$title',
        artist='$artist',
        category='$category',
        video_file='$videoName',
        thumbnail='$thumbName',
        status='$status'
        WHERE id=$id");
     echo "<script>
        window.location.href = window.location.href.split('?')[0];
    </script>";
    exit();
}

/* ================= DELETE ================= */
if(isset($_GET['delete'])){
    $id = $_GET['delete'];

    $q = mysqli_query($conn,"SELECT video_file,thumbnail FROM videos WHERE id=$id");
    if($q && mysqli_num_rows($q) > 0){
        $d = mysqli_fetch_assoc($q);
        
        $video_path = $video_dir . $d['video_file'];
        if($d['video_file'] != "" && file_exists($video_path)){
            unlink($video_path);
        }
        
        $thumb_path = $thumb_dir . $d['thumbnail'];
        if($d['thumbnail'] != 'default.jpg' && file_exists($thumb_path)){
            unlink($thumb_path);
        }

        mysqli_query($conn,"DELETE FROM videos WHERE id=$id");
        echo "<script>alert('Video deleted successfully!');</script>";
        echo "<script>window.location.href = window.location.pathname;</script>";
    }
}

/* ================= FETCH ================= */
$result = mysqli_query($conn,"SELECT * FROM videos ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Video Album Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:#27163a;color:#fff;}
.card{background:#020617;border:none;border-radius:10px;}
.thumbnail-img{height:200px;object-fit:cover;width:100%;border-radius:10px;}
.video-container{position:relative;width:100%;padding-bottom:56.25%;height:0}
.video-container video{position:absolute;top:0;left:0;width:100%;height:100%}
/* Performance optimization */
video{background:#000;}
</style>
</head>

<body>
<div class="container py-4">

<h2 class="text-center mb-4">🎬 Video Album Admin</h2>

<!-- ADD FORM -->
<div class="card p-3 mb-4">
<form method="POST" enctype="multipart/form-data" class="row g-2">
<input class="form-control col" name="title" placeholder="Title" required>
<input class="form-control col" name="artist" placeholder="Artist" required>

<select class="form-select col" name="category" required>
<option value="">Select Category</option>
<?php foreach($categories as $cat){ ?>
<option value="<?php echo $cat; ?>"><?php echo $cat; ?></option>
<?php } ?>
</select>

<select class="form-select col" name="status">
<option value="1">Active</option>
<option value="0">Inactive</option>
</select>

<input type="file" class="form-control col" name="video" accept="video/*" required>
<small class="text-muted">MP4, AVI, MOV, WMV, FLV, WebM</small>

<input type="file" class="form-control col mt-2" name="thumbnail" accept="image/*">
<small class="text-muted">Leave empty for default thumbnail</small>

<button class="btn btn-success col-12 mt-2" name="upload">Upload Video</button>
</form>
</div>

<!-- VIDEO LIST -->
<div class="row">
<?php 
if(mysqli_num_rows($result) > 0){
while($row = mysqli_fetch_assoc($result)){ 
    $video_path = $video_dir . $row['video_file'];
    $thumb_path = $thumb_dir . $row['thumbnail'];
    $video_url = "../../videos/" . $row['video_file']; // FIXED PATH
    $thumb_url = "../../thumbnails/" . $row['thumbnail']; // FIXED PATH
?>
<div class="col-md-4 mb-4">
<div class="card p-3">

<!-- Thumbnail - FIXED PATH -->
<?php if(file_exists($thumb_path) && $row['thumbnail'] != 'default.jpg'){ ?>
<img src="<?php echo $thumb_url; ?>" class="thumbnail-img mb-2"
     onerror="this.src='../../thumbnails/default.jpg'">
<?php } else { ?>
<img src="../../thumbnails/default.jpg" class="thumbnail-img mb-2"> <!-- FIXED -->
<?php } ?>

<h5><?php echo htmlspecialchars($row['title']); ?></h5>
<p><?php echo htmlspecialchars($row['artist']); ?> | <?php echo htmlspecialchars($row['category']); ?></p>

<span class="badge bg-<?php echo $row['status']?'success':'danger'; ?>">
<?php echo $row['status']?'Active':'Inactive'; ?>
</span>

<!-- Video Player - FIXED PATH and PERFORMANCE -->
<div class="video-container mt-2">
<?php if(file_exists($video_path)){ ?>
<video controls preload="none" style="width:100%;height:100%" poster="<?php echo $thumb_url; ?>"> <!-- preload="none" for performance -->
    <source src="<?php echo $video_url; ?>" type="video/mp4"> <!-- FIXED PATH -->
    Your browser does not support HTML5 video.
</video>
<?php } else { ?>
<div class="bg-dark d-flex align-items-center justify-content-center" style="height:100%;min-height:150px">
<span>Video not found</span>
</div>
<?php } ?>
</div>

<div class="d-flex gap-2 mt-2">
<button class="btn btn-warning btn-sm flex-grow-1" data-bs-toggle="modal"
data-bs-target="#edit<?php echo $row['id']; ?>">Edit</button>

<a href="?delete=<?php echo $row['id']; ?>"
class="btn btn-danger btn-sm flex-grow-1"
onclick="return confirm('Delete this video?')">Delete</a>
</div>

</div>
</div>

<!-- EDIT MODAL -->
<div class="modal fade" id="edit<?php echo $row['id']; ?>">
<div class="modal-dialog">
<div class="modal-content bg-dark text-white">
<form method="POST" enctype="multipart/form-data">

<div class="modal-header">
<h5>Edit Video</h5>
</div>

<div class="modal-body">
<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

<input class="form-control mb-2" name="title" value="<?php echo htmlspecialchars($row['title']); ?>">
<input class="form-control mb-2" name="artist" value="<?php echo htmlspecialchars($row['artist']); ?>">

<select class="form-select mb-2" name="category">
<?php foreach($categories as $cat){ ?>
<option value="<?php echo $cat; ?>" <?php if($row['category']==$cat) echo "selected"; ?>>
<?php echo $cat; ?>
</option>
<?php } ?>
</select>

<select class="form-select mb-2" name="status">
<option value="1" <?php if($row['status']==1) echo "selected"; ?>>Active</option>
<option value="0" <?php if($row['status']==0) echo "selected"; ?>>Inactive</option>
</select>

<label>Current Video: <?php echo $row['video_file']; ?></label>
<input type="file" class="form-control mb-2" name="video" accept="video/*">
<small class="text-muted">Leave empty to keep current video</small>

<label class="mt-2">Current Thumbnail: <?php echo $row['thumbnail']; ?></label>
<input type="file" class="form-control" name="thumbnail" accept="image/*">
<small class="text-muted">Leave empty to keep current thumbnail</small>

</div>

<div class="modal-footer">
<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
<button class="btn btn-success" name="update">Update</button>
</div>

</form>
</div>
</div>
</div>

<?php } 
} else {
    echo '<div class="col-12 text-center"><div class="card p-4"><h4>No videos found</h4></div></div>';
}
?>
</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Performance optimization - pause all videos when page loads
document.addEventListener('DOMContentLoaded', function() {
    const videos = document.querySelectorAll('video');
    videos.forEach(video => {
        video.pause();
        video.currentTime = 0;
    });
});

// Auto-pause other videos when one plays
document.addEventListener('play', function(e) {
    if(e.target.tagName.toLowerCase() === 'video') {
        const videos = document.querySelectorAll('video');
        videos.forEach(video => {
            if(video !== e.target && !video.paused) {
                video.pause();
            }
        });
    }
}, true);
</script>
</body>
</html>