<?php 
include('includes/db.php'); 
include 'includes/nav.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Echo Beat | Events</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box}

body{
  font-family:Segoe UI,sans-serif;
  background:linear-gradient(135deg,#0f0c29,#302b63,#24243e);
  color:#fff;
  min-height:100vh;
}

/* Title */
.page-title{
  text-align:center;
  font-size:2.6rem;
  margin:70px 0;
  background:linear-gradient(90deg,#00f5d4,#5f0fff,#ff4d6d);
  -webkit-background-clip:text;
  color:transparent;
}

/* Card */
.event-card{
  background:rgba(255,255,255,.08);
  border-radius:22px;
  padding:25px;
  height:100%;
  transition:.3s;
}

/* Artist */
.event-artist{
  display:flex;
  align-items:center;
  gap:15px;
  margin-bottom:15px;
}

.event-artist img{
  width:65px;
  height:65px;
  border-radius:50%;
  object-fit:cover;
  box-shadow:0 0 20px rgba(0,245,212,.6);
}

.event-artist h3{
  font-size:1.2rem;
  margin:0;
}

/* Info */
.event-info div{
  margin-bottom:8px;
  font-size:.95rem;
  opacity:.9;
}

/* Button */
.book-btn{
  display:inline-block;
  margin-top:15px;
  padding:10px 18px;
  border-radius:12px;
  background:linear-gradient(135deg,#00f5d4,#5f0fff);
  color:#000;
  font-weight:600;
  text-decoration:none;
}
.book-btn:hover{
  transform:scale(1.05);
  box-shadow:0 0 25px rgba(0,245,212,.6);
}
</style>
</head>

<body>

<div class="container pb-5">
  <h1 class="page-title">📅 Upcoming Events</h1>

  <!-- ROW WITH GAP -->
  <div class="row g-4 g-lg-5">

    <?php
    $result = mysqli_query($conn,"SELECT * FROM events ORDER BY event_date ASC");
    while($e = mysqli_fetch_assoc($result)){
    ?>

    <!-- COLUMN -->
    <div class="col-12 col-md-6 col-lg-4">
      <div class="event-card">

        <div class="event-artist">
          <img src="images/<?= $e['image']; ?>" alt="">
          <h3><?= $e['artist']; ?></h3>
        </div>

        <div class="event-info">
          <div>📅 <?= date('d M Y', strtotime($e['event_date'])); ?></div>
          <div>⏰ <?= $e['event_time']; ?></div>
          <div>📍 <?= $e['venue']; ?></div>
        </div>

        <a href="booking.php?event_id=<?= $e['id']; ?>" class="book-btn">
          Book Now
        </a>

      </div>
    </div>

    <?php } ?>

  </div>
</div>

<?php include 'includes/footer.php'; ?>

</body>
</html>
