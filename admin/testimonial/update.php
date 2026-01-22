<?php
include('../../includes/db.php');


if(!isset($_GET['id'])){
    die("ID missing");
}

$id = $_GET['id'];
$result = mysqli_query($conn,"SELECT * FROM testimonials WHERE id=$id");
$testimonial = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){
    $name   = $_POST['name'];
    $role   = $_POST['role'];
    $review = $_POST['review'];
    $stars  = $_POST['stars'];

    if(!empty($_FILES['image']['name'])){
        $image = $_FILES['image']['name'];
        $tmp   = $_FILES['image']['tmp_name'];
        move_uploaded_file($tmp,"../../images/".$image);

        mysqli_query($conn,
        "UPDATE testimonials SET
         name='$name', role='$role', review='$review',
         stars='$stars', image='$image'
         WHERE id=$id");
    } else {
        mysqli_query($conn,
        "UPDATE testimonials SET
         name='$name', role='$role', review='$review',
         stars='$stars'
         WHERE id=$id");
    }

    header("Location: manage.php");
    exit;
}
?>

   <style>
*{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body{
    min-height: 100vh;
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg,#2b1055,#3c1b7a,#5f3dc4);
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Form Card */
form{
    width: 520px;
    background: linear-gradient(180deg,#1c0f33,#2a1550);
    padding: 30px;
    border-radius: 16px;
    box-shadow: 0 20px 50px rgba(128,0,255,0.45);
    color: #fff;
}

/* Inputs */
form input[type="text"],
form textarea,
form select{
    width: 100%;
    padding: 13px 15px;
    margin-bottom: 16px;
    background: #2d1a52;
    border: 1px solid #7f5af0;
    border-radius: 10px;
    color: #fff;
    font-size: 15px;
    outline: none;
}

form textarea{
    min-height: 120px;
    resize: none;
}

form select{
    cursor: pointer;
}

/* Labels / Text */
form p{
    color: #d5c6ff;
    font-size: 14px;
    margin-bottom: 6px;
}

/* Image Preview */
form img{
    width: 80px;
    border-radius: 10px;
    border: 2px solid #7f5af0;
    margin-bottom: 14px;
}

/* File input */
form input[type="file"]{
    margin-bottom: 20px;
    color: #d5c6ff;
}

/* Button */
button{
    width: 100%;
    padding: 14px;
    background: linear-gradient(90deg,#7f5af0,#a78bfa);
    border: none;
    border-radius: 30px;
    color: #fff;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s ease;
}

button:hover{
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(167,139,250,0.6);
}
</style>


<form action="update.php?id=<?php echo $id; ?>" method="POST" enctype="multipart/form-data">

    <input type="text" name="name" value="<?php echo $testimonial['name']; ?>" required>
    <input type="text" name="role" value="<?php echo $testimonial['role']; ?>">
    <textarea name="review"><?php echo $testimonial['review']; ?></textarea>

    <select name="stars">
        <option value="5" <?php if($testimonial['stars']==5) echo "selected"; ?>>★★★★★</option>
        <option value="4" <?php if($testimonial['stars']==4) echo "selected"; ?>>★★★★</option>
        <option value="3" <?php if($testimonial['stars']==3) echo "selected"; ?>>★★★</option>
    </select>

    <p>Current Image:</p>
    <img src="../../images/<?php echo $testimonial['image']; ?>" width="80">

    <input type="file" name="image">
    <button name="update">Update Testimonial</button>
</form>
