<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
  <meta name="description" content=""/>
  <meta name="author" content=""/>
  <style>
/* Page Background */
body.bg-theme1{
    background: linear-gradient(135deg,#2b1055,#3c1b7a,#5f3dc4) !important;
    min-height: 100vh;
    font-family: 'Segoe UI', sans-serif;
}

/* Form Card */
form{
    max-width: 520px;
    margin: 80px auto;
    background: linear-gradient(180deg,#1c0f33,#2a1550);
    padding: 30px;
    border-radius: 16px;
    box-shadow: 0 20px 45px rgba(128,0,255,0.45);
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

form input::placeholder,
form textarea::placeholder{
    color: #cdbfff;
}

/* Select */
form select{
    cursor: pointer;
}

/* File input */
form input[type="file"]{
    margin-bottom: 18px;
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


#pageloader-overlay{
    background: rgba(43,16,85,0.85);
}
</style>

</head>

<body class="bg-theme bg-theme1">

<!-- start loader -->
   <div id="pageloader-overlay" class="visible incoming"><div class="loader-wrapper-outer"><div class="loader-wrapper-inner" ><div class="loader"></div></div></div></div>
   <!-- end loader -->
<?php
include('../../includes/db.php');
include('../../includes/navbar.php');


if(isset($_POST['submit'])){
    $name  = $_POST['name'];
    $role  = $_POST['role'];
    $review= $_POST['review'];
    $stars = $_POST['stars'];

    $image = $_FILES['image']['name'];
    $tmp   = $_FILES['image']['tmp_name'];
    move_uploaded_file($tmp, "../../images/".$image);

    mysqli_query($conn,
      "INSERT INTO testimonials(name, role, image, review, stars)
       VALUES('$name','$role','$image','$review','$stars')");
}
?>

<form method="POST" enctype="multipart/form-data">
    <input type="text" name="name" placeholder="User Name" required>
    <input type="text" name="role" placeholder="Role">
    <textarea name="review" placeholder="Review"></textarea>

    <select name="stars">
        <option value="5">★★★★★</option>
        <option value="4">★★★★</option>
        <option value="3">★★★</option>
    </select>

    <input type="file" name="image">
    <button name="submit">Add Testimonial</button>
</form>


  <!-- Bootstrap core JavaScript-->
  <script src="../../assets/js/jquery.min.js"></script>
  <script src="../../assets/js/popper.min.js"></script>
  <script src="../../assets/js/bootstrap.min.js"></script>
	
  <!-- simplebar js -->
  <script src="../../assets/plugins/simplebar/js/simplebar.js"></script>
  <!-- sidebar-menu js -->
  <script src="../../assets/js/sidebar-menu.js"></script>
  
  <!-- Custom scripts -->
  <script src="../../assets/js/app-script.js"></script>
	
</body>
</html>
