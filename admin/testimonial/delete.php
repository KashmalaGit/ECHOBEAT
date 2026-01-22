<?php
include('../../includes/db.php');



if(isset($_GET['id'])){
    $id = $_GET['id'];

   
    $get = mysqli_query($conn,"SELECT image FROM testimonials WHERE id=$id");
    $row = mysqli_fetch_assoc($get);

    if($row['image']){
        unlink("../../images/".$row['image']);
    }

    mysqli_query($conn,"DELETE FROM testimonials WHERE id=$id");
}

header("Location: manage.php");
exit;?>
