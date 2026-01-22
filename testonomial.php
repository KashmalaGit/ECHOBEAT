<?php
include 'includes/nav.php';
include('includes/db.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Echo Beat | Testimonials</title>

<style>
*{margin:0;padding:0;box-sizing:border-box}

body{
  font-family:Segoe UI,sans-serif;
  background:linear-gradient(135deg,#0f0c29,#302b63,#24243e);
  color:#fff;
  min-height:100vh;
  padding:0px;
}

.container{
  max-width:1200px;
  margin:0 auto 80px;
}

/* TITLE */
.page-title{
  text-align:center;
  font-size:2.6rem;
  margin:75px;
  background:linear-gradient(90deg,#00f5d4,#5f0fff,#ff4d6d);
  -webkit-background-clip:text;
  color:transparent;
}

/* GRID */
.testimonial-grid{
  display:grid;
  grid-template-columns:repeat(3,1fr);
  gap:30px;
}

@media(max-width:992px){
  .testimonial-grid{grid-template-columns:repeat(2,1fr)}
}
@media(max-width:576px){
  .testimonial-grid{grid-template-columns:1fr}
}

/* CARD */
.testimonial-card{
  background:rgba(255,255,255,.08);
  border-radius:22px;
  padding:25px;
  position:relative;
  transition:.4s;
}

.testimonial-card:hover{
  transform:translateY(-10px);
  box-shadow:0 0 40px rgba(0,245,212,.35);
}

/* USER INFO */
.user{
  display:flex;
  align-items:center;
  gap:15px;
  margin-bottom:15px;
}

.user img{
  width:65px;
  height:65px;
  border-radius:50%;
  object-fit:cover;
  box-shadow:0 0 20px rgba(0,245,212,.6);
}

.user h3{
  font-size:1.1rem;
}

.user span{
  font-size:.85rem;
  opacity:.7;
}

/* REVIEW */
.review{
  font-size:.95rem;
  line-height:1.6;
  opacity:.9;
}

/* STARS */
.stars{
  margin-top:15px;
  color:#00f5d4;
  font-size:1.1rem;
}
</style>
</head>

<body>

<div class="container">
  <h1 class="page-title">💬 What People Say</h1>

 <div class="testimonial-grid">
<?php
$result = mysqli_query($conn,"SELECT * FROM testimonials");
while($row = mysqli_fetch_assoc($result)){
?>
  <div class="testimonial-card">
    <div class="user">
      <img src="images/<?php echo $row['image']; ?>">
      <div>
        <h3><?php echo $row['name']; ?></h3>
        <span><?php echo $row['role']; ?></span>
      </div>
    </div>

    <p class="review"><?php echo $row['review']; ?></p>

    <div class="stars">
      <?php
      for($i=1;$i<=5;$i++){
        echo $i <= $row['stars'] ? "★" : "☆";
      }
      ?>
    </div>
  </div>
<?php } ?>
</div>

  </div>
</div>
<?php include 'includes/footer.php'; ?>
</body>
</html>
