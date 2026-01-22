<?php
include('../../includes/db.php');


/* 1️⃣ ID check */
if(!isset($_GET['id'])){
    die("Event ID missing");
}

$id = $_GET['id'];

/* 2️⃣ Existing event fetch */
$result = mysqli_query($conn, "SELECT * FROM events WHERE id=$id");
$event = mysqli_fetch_assoc($result);

/* 3️⃣ Update event */
if(isset($_POST['update'])){

    $artist = $_POST['artist'];
    $date   = $_POST['date'];
    $time   = $_POST['time'];
    $venue  = $_POST['venue'];

    /* Image update (optional) */
    if($_FILES['image']['name'] != ""){
        $img = $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../../images/".$img);

        $sql = "UPDATE events SET 
                artist='$artist',
                event_date='$date',
                event_time='$time',
                venue='$venue',
                image='$img'
                WHERE id=$id";
    } else {
        $sql = "UPDATE events SET 
                artist='$artist',
                event_date='$date',
                event_time='$time',
                venue='$venue'
                WHERE id=$id";
    }

    mysqli_query($conn, $sql);
    header("Location: manage.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Event</title>
<style>
/* Body & font */
body {
    background: linear-gradient(135deg,#2b1055,#3c1b7a,#5f3dc4);
    font-family: 'Segoe UI', sans-serif;
    margin:0;
    padding:0;
    color:#fff;
}

/* Form Wrapper Card */
form {
    max-width: 450px;
    margin: 80px auto;
    background: linear-gradient(180deg,#1c0f33,#2a1550);
    padding: 30px 40px;
    border-radius: 16px;
    box-shadow: 0 20px 45px rgba(128,0,255,0.35);
    display: flex;
    flex-direction: column;
    gap: 18px;
}

/* Form Heading */
form h2 {
    text-align: center;
    font-size: 26px;
    margin-bottom: 15px;
    color: #e0c7ff;
    font-weight: 700;
}

/* Inputs & File */
input[type="text"],
input[type="date"],
input[type="file"] {
    width: 100%;
    padding: 12px 14px;
    font-size: 15px;
    border-radius: 10px;
    border: 1px solid #d1d5db;
    outline: none;
    transition: 0.3s;
}

input[type="text"]:focus,
input[type="date"]:focus,
input[type="file"]:focus {
    border-color: #7c3aed;
    box-shadow: 0 0 0 3px rgba(124,58,237,0.15);
}

/* Image Preview */
img {
    width: 120px;
    border-radius: 10px;
    margin-bottom: 10px;
    border: 2px solid #7c3aed;
}

/* Button */
button {
    padding: 12px;
    background: linear-gradient(90deg,#7f5af0,#a78bfa);
    color: #fff;
    font-weight: 600;
    border: none;
    border-radius: 12px;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    background: linear-gradient(90deg,#5b21b6,#7c3aed);
    box-shadow: 0 6px 18px rgba(167,139,250,0.4);
}

/* Labels (optional if you want them) */
label {
    font-weight: 600;
    margin-bottom: 4px;
    color: #cbb6ff;
}

/* Responsive */
@media(max-width:500px){
    form {
        margin: 30px 15px;
        padding: 25px;
    }
    img {
        width: 100px;
    }
    button {
        padding: 10px;
    }
}
</style>

</style>
</head>

<body>

<form method="POST" enctype="multipart/form-data">
    <input type="text" name="artist" value="<?php echo $event['artist']; ?>" required>

    <img src="../../images/<?php echo $event['image']; ?>" alt="">
    <input type="file" name="image">

    <input type="date" name="date" value="<?php echo $event['event_date']; ?>" required>
    <input type="text" name="time" value="<?php echo $event['event_time']; ?>" required>
    <input type="text" name="venue" value="<?php echo $event['venue']; ?>" required>

    <button name="update">Update Event</button>
</form>

</body>
</html>
