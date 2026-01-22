<?php
include('../../includes/db.php');
include('../../includes/navbar.php');
$categories = ['Music', 'Sad', 'Romantic', 'Pop'];

/* ================= ADD ================= */
if(isset($_POST['upload'])){
    $title = mysqli_real_escape_string($conn,$_POST['title']);
    $artist = mysqli_real_escape_string($conn,$_POST['artist']);
    $category = mysqli_real_escape_string($conn,$_POST['category']);
    $status = $_POST['status'];


    $audioName = time().'_'.$_FILES['audio']['name'];
    $audioTmp = $_FILES['audio']['tmp_name'];
    $audioPath = "../../audios/".$audioName;
    
  
    if (!file_exists('../../audios')) {
        mkdir('../../audios', 0777, true);
    }
    
    if(move_uploaded_file($audioTmp, $audioPath)){
      
        if(!empty($_FILES['thumbnail']['name'])){
            $thumbName = time().'_'.$_FILES['thumbnail']['name'];
            $thumbTmp = $_FILES['thumbnail']['tmp_name'];
            $thumbPath = "../../thumbnails/".$thumbName;
            
            
            if (!file_exists('../../thumbnails')) {
                mkdir('../../thumbnails', 0777, true);
            }
            
            move_uploaded_file($thumbTmp, $thumbPath);
        } else {
            $thumbName = "default.jpg";
        }

    
        $insert = mysqli_query($conn,"INSERT INTO audios 
            (title, artist, category, audio_file, thumbnail, status) 
            VALUES('$title','$artist','$category','$audioName','$thumbName','$status')");
        
        if($insert){
            echo "<script>alert('Audio uploaded successfully!');</script>";
        }
    }
}




if(isset($_POST['update'])){
    $id = $_POST['id'];
    $title = mysqli_real_escape_string($conn,$_POST['title']);
    $artist = mysqli_real_escape_string($conn,$_POST['artist']);
    $category = mysqli_real_escape_string($conn,$_POST['category']);
    $status = $_POST['status'];


    $current_data = mysqli_query($conn, "SELECT audio_file, thumbnail FROM audios WHERE id=$id");
    $row = mysqli_fetch_assoc($current_data);
    $current_audio = $row['audio_file'];
    $current_thumb = $row['thumbnail'];

    if(!empty($_FILES['new_audio']['name'])){
    
        $old_audio_path = "../../audios/".$current_audio;
        if(file_exists($old_audio_path) && $current_audio != 'default.mp3'){
            unlink($old_audio_path);
        }
        
       
        $new_audio_name = time().'_'.$_FILES['new_audio']['name'];
        $new_audio_tmp = $_FILES['new_audio']['tmp_name'];
        $new_audio_path = "../../audios/".$new_audio_name;
        
        if(move_uploaded_file($new_audio_tmp, $new_audio_path)){
            $audio_file = $new_audio_name;
        } else {
            $audio_file = $current_audio; 
        }
    } else {
        $audio_file = $current_audio; 
    }
    

    if(!empty($_FILES['new_thumbnail']['name'])){
      
        if($current_thumb != 'default.jpg'){
            $old_thumb_path = "../../thumbnails/".$current_thumb;
            if(file_exists($old_thumb_path)){
                unlink($old_thumb_path);
            }
        }
        

        $new_thumb_name = time().'_'.$_FILES['new_thumbnail']['name'];
        $new_thumb_tmp = $_FILES['new_thumbnail']['tmp_name'];
        $new_thumb_path = "../../thumbnails/".$new_thumb_name;
        
        if(move_uploaded_file($new_thumb_tmp, $new_thumb_path)){
            $thumbnail = $new_thumb_name;
        } else {
            $thumbnail = $current_thumb; 
        }
    } else {
        $thumbnail = $current_thumb; 
    }

    $update = mysqli_query($conn,"UPDATE audios SET
        title='$title',
        artist='$artist',
        category='$category',
        status='$status',
        audio_file='$audio_file',
        thumbnail='$thumbnail'
        WHERE id=$id
    ");
  if(isset($_GET['uploaded'])): ?>
<script>alert('Audio uploaded successfully!');</script>
<?php endif; 

}


/* ================= DELETE ================= */
if(isset($_GET['delete'])){
    $id = $_GET['delete'];

    $q = mysqli_query($conn,"SELECT audio_file, thumbnail FROM audios WHERE id=$id");
    if($q && mysqli_num_rows($q) > 0){
        $d = mysqli_fetch_assoc($q);
        
        $audioFile = "../../audios/".$d['audio_file'];
        if(file_exists($audioFile) && is_file($audioFile)){
            unlink($audioFile);
        }
        
       
        if($d['thumbnail'] != 'default.jpg'){
            $thumbFile = "../../thumbnails/".$d['thumbnail'];
            if(file_exists($thumbFile) && is_file($thumbFile)){
                unlink($thumbFile);
            }
        }
        
        
        mysqli_query($conn,"DELETE FROM audios WHERE id=$id");
        echo "<script>alert('Audio deleted successfully!');</script>";
    }
    echo "<script>
    alert('Audio deleted successfully!');
    window.location.href='".$_SERVER['PHP_SELF']."';
</script>";
exit;

}

/* ================= FILTER ================= */
$where = [];
if(!empty($_GET['search'])){
    $s = mysqli_real_escape_string($conn, $_GET['search']);
    $where[] = "(title LIKE '%$s%' OR artist LIKE '%$s%')";
}
if(!empty($_GET['category'])){
    $c = mysqli_real_escape_string($conn, $_GET['category']);
    $where[] = "category='$c'";
}

$sql = "SELECT * FROM audios";
if(count($where) > 0){
    $sql .= " WHERE ".implode(" AND ",$where);
}
$sql .= " ORDER BY id DESC";
$result = mysqli_query($conn,$sql);
?>



<!DOCTYPE html>
<html>
<head>
<title>Audio Album Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background: #27163a;color:#fff;}
.card{background:#020617;border:none}
.audio-player{width:100%;margin:10px 0;}
.audio-player::-webkit-media-controls-panel{background:#1e293b;}
.audio-player::-webkit-media-controls-play-button{background:#3b82f6;border-radius:50%;}
.thumbnail-img{height:200px;object-fit:cover;width:100%;border-radius:5px;}
.badge{font-size:12px}


audio[controls] { 
    display: block; 
    width: 100%; 
}


</style>
</head>

<body>
<div class="container py-4">

<h2 class="text-center mb-4">🎧 Audio Album Admin</h2>


<div class="card p-3 mb-4">
<form method="POST" enctype="multipart/form-data" class="row g-3">
    <div class="col-md-3">
        <input class="form-control" name="title" placeholder="Title" required>
    </div>
    <div class="col-md-2">
        <input class="form-control" name="artist" placeholder="Artist" required>
    </div>
    <div class="col-md-2">
        <select class="form-select" name="category" required>
            <option value="">Select Category</option>
            <?php foreach($categories as $cat): ?>
                <option value="<?php echo $cat; ?>"><?php echo $cat; ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-2">
        <select class="form-select" name="status">
            <option value="1">Active</option>
            <option value="0">Inactive</option>
        </select>
    </div>
    <div class="col-md-3">
        <input type="file" class="form-control" name="audio" accept=".mp3,.wav,.ogg,.m4a" required>
        <small class="text-muted">Supported: MP3, WAV, OGG</small>
    </div>
    <div class="col-md-3">
        <input type="file" class="form-control" name="thumbnail" accept="image/*">
        <small class="text-muted">Optional - JPG/PNG</small>
    </div>
    <div class="col-12">
        <button class="btn btn-success w-100" name="upload">Upload Audio</button>
    </div>
</form>
</div>

<!-- FILTER -->
<div class="card p-3 mb-4">
<form method="GET" class="row g-3">
    <div class="col-md-5">
        <input class="form-control" name="search" placeholder="Search by title or artist" 
               value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
    </div>
    <div class="col-md-5">
        <select class="form-select" name="category">
            <option value="">All Categories</option>
            <?php foreach($categories as $cat): ?>
                <option value="<?php echo $cat; ?>" 
                    <?php if(!empty($_GET['category']) && $_GET['category']==$cat) echo "selected"; ?>>
                    <?php echo $cat; ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-2">
        <button class="btn btn-primary w-100">Filter</button>
    </div>
</form>
</div>

<div class="row">
<?php if(mysqli_num_rows($result) > 0): ?>
<?php while($row=mysqli_fetch_assoc($result)): ?>
<div class="col-md-4 mb-4">
<div class="card p-3">

    <?php
    $thumbPath = "../../thumbnails/".$row['thumbnail'];
    $defaultThumb = "../../thumbnails/default.jpg";
    ?>
  <img src="<?php echo (file_exists($thumbPath) && $row['thumbnail'] != '') 
    ? $thumbPath.'?v='.$row['id'] 
    : $defaultThumb; ?>" 
     class="thumbnail-img mb-3">


    <h5><?php echo htmlspecialchars($row['title']);?></h5>
    <p class="mb-1">
        <strong>Artist:</strong> <?php echo htmlspecialchars($row['artist']);?>
    </p>
    <p class="mb-2">
        <strong>Category:</strong> <?php echo htmlspecialchars($row['category']);?>
    </p>

    <span class="badge bg-<?php echo $row['status']?'success':'danger';?> mb-3">
        <?php echo $row['status']?'Active':'Inactive';?>
    </span>

   
    <?php
    $audioPath = "../../audios/".$row['audio_file'];
    if(file_exists($audioPath)):
    ?>
    <audio controls class="audio-player" preload="none">
       <source src="<?php echo $audioPath.'?v='.$row['id']; ?>" type="audio/mpeg">

        Your browser does not support the audio element.
    </audio>
    <?php else: ?>
    <div class="alert alert-warning p-2 text-center">
        <small>Audio file not found!</small>
    </div>
    <?php endif; ?>

    <div class="d-flex gap-2 mt-3">
        <button class="btn btn-warning btn-sm flex-grow-1" 
                data-bs-toggle="modal"
                data-bs-target="#edit<?php echo $row['id'];?>">
            Edit
        </button>
        
        <a href="?delete=<?php echo $row['id'];?>"
           class="btn btn-danger btn-sm flex-grow-1"
           onclick="return confirm('Are you sure you want to delete this audio?')">
            Delete
        </a>
    </div>
</div>
</div>


<div class="modal fade" id="edit<?php echo $row['id'];?>">
<div class="modal-dialog modal-lg">
<div class="modal-content bg-dark text-white">
<form method="POST" enctype="multipart/form-data">
    <div class="modal-header">
        <h5>Edit Audio: <?php echo htmlspecialchars($row['title']); ?></h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
    </div>
    <div class="modal-body">
        <input type="hidden" name="id" value="<?php echo $row['id'];?>">
        
        <div class="row">

            <div class="col-md-6">
                <div class="card bg-secondary mb-3">
                    <div class="card-header">Current Info</div>
                    <div class="card-body">
                        <p><strong>Current Audio:</strong> <?php echo $row['audio_file']; ?></p>
                        <p><strong>Current Thumbnail:</strong> <?php echo $row['thumbnail']; ?></p>
                      
                        <?php
                        $currentThumb = "../../thumbnails/".$row['thumbnail'];
                        if(file_exists($currentThumb)):
                        ?>
                        <img src="<?php echo $currentThumb; ?>" 
                             class="img-fluid mt-2 rounded" 
                             style="max-height: 150px;">
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            

            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input class="form-control" name="title" 
                           value="<?php echo htmlspecialchars($row['title']);?>" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Artist</label>
                    <input class="form-control" name="artist" 
                           value="<?php echo htmlspecialchars($row['artist']);?>" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <select class="form-select" name="category" required>
                        <option value="">Select Category</option>
                        <?php foreach($categories as $cat): ?>
                            <option value="<?php echo $cat; ?>" 
                                <?php if($row['category'] == $cat) echo "selected"; ?>>
                                <?php echo $cat; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select class="form-select" name="status">
                        <option value="1" <?php if($row['status']==1) echo "selected";?>>Active</option>
                        <option value="0" <?php if($row['status']==0) echo "selected";?>>Inactive</option>
                    </select>
                </div>
            </div>
            
            
            <div class="col-12 mt-3">
                <div class="card bg-secondary">
                    <div class="card-header">Update Files (Optional)</div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Update Audio File</label>
                                <input type="file" class="form-control" name="new_audio" accept=".mp3,.wav,.ogg,.m4a">
                                <small class="text-muted">Leave empty to keep current audio</small>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Update Thumbnail</label>
                                <input type="file" class="form-control" name="new_thumbnail" accept="image/*">
                                <small class="text-muted">Leave empty to keep current thumbnail</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-success" name="update">Update Audio</button>
    </div>
</form>
</div>
</div>
</div>
<?php endwhile; ?>
<?php else: ?>
<div class="col-12">
    <div class="card p-5 text-center">
        <h4>No audios found</h4>
        <p>Upload your first audio using the form above.</p>
    </div>
</div>
<?php endif; ?>
</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>

document.addEventListener('DOMContentLoaded', function() {
    initFilters();
    initAudioPlayer();
    setupAudioErrorHandling();
    updateMusicCount();
});

    
  



</script>


</body>
</html>