<style>
body{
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
<?php
include('../../includes/db.php');


if(isset($_POST['save'])){
  $artist = $_POST['artist'];
  $date = $_POST['date'];
  $time = $_POST['time'];
  $venue = $_POST['venue'];

  $img = $_FILES['image']['name'];
  move_uploaded_file($_FILES['image']['tmp_name'], "../../images/".$img);

  mysqli_query($conn,"INSERT INTO events 
  (artist,image,event_date,event_time,venue)
  VALUES ('$artist','$img','$date','$time','$venue')");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="add.php" method="POST" enctype="multipart/form-data">
  <input type="text" name="artist" placeholder="Artist Name" required>
  <input type="file" name="image" required>
  <input type="date" name="date" required>
  <input type="text" name="time" placeholder="Time" required>
  <input type="text" name="venue" placeholder="Venue" required>
  <button name="save">Add Event</button>
</form>

</body>
</html>