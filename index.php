<?php
include ('./includes/db.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>Echobeat</title>

    <link rel="icon" href="img/core-img/favicon.ico">
    <link rel="stylesheet" href="style.css">

    <style>
        html, body {
    height: 100%;
    margin: 0;
    display: flex;
    flex-direction: column;
}
.main-content {
    flex: 1;
}

        .single-artists img,
        .single-top-item img,
        .single-new-item img{
            width:60px;
            height:60px;
            border-radius:50%;
            object-fit:cover;
        }
        
        .single-artists .thumbnail,
        .single-top-item .thumbnail,
        .single-new-item .thumbnail {
            flex-shrink: 0;
            margin-right: 15px;
        }
        
        .single-artists .content-,
        .single-top-item .content-,
        .single-new-item .content- {
            flex-grow: 1;
        }
        
        .single-artists .content- p,
        .single-top-item .content- p,
        .single-new-item .content- p {
            margin: 0;
            font-size: 14px;
            color: #777;
        }
        
        .single-artists .content- h6,
        .single-top-item .content- h6,
        .single-new-item .content- h6 {
            margin: 0 0 5px 0;
            font-size: 16px;
            color: #333;
        }
    </style>

</head>

<body>
    <div class="main-content">

    <div class="preloader d-flex align-items-center justify-content-center">
        <div class="lds-ellipsis">
            <div></div>
            <div></div>
            <div></div>
            <div></div>
        </div>
    </div>


    <?php
        include ('includes/nav.php')
    ?>

    <section class="hero-area">
        <div class="hero-slides owl-carousel">
          
            <div class="single-hero-slide d-flex align-items-center justify-content-center">
            
                <div class="slide-img bg-img" style="background-image: url(./images/bg-1.jpg);"></div>
            
                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <div class="hero-slides-content text-center">
                                <h6 data-animation="fadeInUp" data-delay="100ms">Latest album</h6>
                                <h2 data-animation="fadeInUp" data-delay="300ms">Classic <span>Classic</span></h2>
                                <a data-animation="fadeInUp" data-delay="500ms" href="Videoalbum.php" class="btn oneMusic-btn mt-50">Discover <i class="fa fa-angle-double-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Single Hero Slide -->
            <div class="single-hero-slide d-flex align-items-center justify-content-center">
      
                <div class="slide-img bg-img" style="background-image: url(./images/e5.jpg);"></div>
                
                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <div class="hero-slides-content text-center">
                                <h6 data-animation="fadeInUp" data-delay="100ms">Latest album</h6>
                                <h2 data-animation="fadeInUp" data-delay="300ms">DREAM <span>DREAM </span></h2>
                                <a data-animation="fadeInUp" data-delay="500ms" href="Videoalbum.php" class="btn oneMusic-btn mt-50">Discover <i class="fa fa-angle-double-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
 

    <!-- ##### Latest Albums Area Start ##### -->
    <section class="latest-albums-area section-padding-100">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="section-heading style-2">
                        <p>See what's new</p>
                        <h2>Latest Albums</h2>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-12 col-lg-9">
                    <div class="ablums-text text-center mb-70">
                        <p>Explore the latest music albums from top national and international artists.Feel it. Play it. Repeat it.
Late nights. Real emotions.</p>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="albums-slideshow owl-carousel">
                      <?php
                      $result = mysqli_query($conn, "SELECT * FROM artists LIMIT 7");
                      while($row = mysqli_fetch_assoc($result)){
                      ?>
                      <div class="single-album">
                          <img src="images/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
                          <div class="album-info">
                              <a href="#"><h5><?php echo $row['name']; ?></h5></a>
                              <p><?php echo substr($row['bio'], 0, 50) . '...'; ?></p>
                          </div>
                      </div>
                      <?php } ?>
                    </div>
                </div>
            </div>
        </div>
  <section class="featured-artist-area section-padding-100 bg-img bg-overlay bg-fixed" style="background-image: url(./images/concert-2527495_1280.jpg);">
        <div class="container">
            <div class="row align-items-end">
                <div class="col-12 col-md-5 col-lg-4">
                    <div class="featured-artist-thumb">
                        <img src="images/download.jpg" height="200px" alt="">
                    </div>
                </div>
                <div class="col-12 col-md-7 col-lg-8">
                    <div class="featured-artist-content">
                        <!-- Section Heading -->
                        <div class="section-heading white text-left mb-30">
                            <p>See what’s new</p>
                            <h2>Buy What’s New</h2>
                        </div>
                        <p>Talwinder blends raw emotions with modern Punjabi vibes, creating music that speaks straight to the soul. Where Punjabi roots meet global sound — Talwinder’s music hits different.</p>
                       <div class="song-play-area">
                            <div class="song-name">
                                <p>01. Main Hit Song</p>
                            </div>
                            <audio preload="auto" controls>
                                <source src="./audios/palpal.mp3">
                            </audio>
                        </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

  
    <section class="miscellaneous-area section-padding-100-0">
        <div class="container">
            <div class="row">
                <!-- ***** Weeks Top ***** -->
                <div class="col-12 col-lg-4">
                    <div class="weeks-top-area mb-100">
                        <div class="section-heading text-left mb-50 wow fadeInUp" data-wow-delay="50ms">
                            <p>See what's new</p>
                            <h2>This week's top</h2>
                        </div>

                        <?php
                   
                        $top_result = mysqli_query($conn, "SELECT * FROM artists LIMIT 6");
                        $delay = 100;
                        while($artist = mysqli_fetch_assoc($top_result)){
                        ?>
                    
                        <div class="single-top-item d-flex wow fadeInUp" data-wow-delay="<?php echo $delay; ?>ms">
                            <div class="thumbnail">
                                <img src="images/<?php echo $artist['image']; ?>" alt="<?php echo $artist['name']; ?>">
                            </div>
                            <div class="content-">
                                <h6><?php echo $artist['name']; ?></h6>
                                <p><?php echo $artist['bio']; ?></p>
                            </div>
                        </div>
                        <?php 
                            $delay += 50;
                        } 
                        ?>

                    </div>
                </div>

                <!-- ***** New Hits Songs ***** -->
                <div class="col-12 col-lg-4">
                    <div class="new-hits-area mb-100">
                        <div class="section-heading text-left mb-50 wow fadeInUp" data-wow-delay="50ms">
                            <p>See what's new</p>
                            <h2>New Hits</h2>
                        </div>

                        <?php
                       
                        $new_hits_result = mysqli_query($conn, "SELECT * FROM artists ORDER BY RAND() LIMIT 6");
                        $delay = 100;
                        while($artist = mysqli_fetch_assoc($new_hits_result)){
                        ?>
                        <!-- Single Top Item -->
                        <div class="single-new-item d-flex align-items-center justify-content-between wow fadeInUp" data-wow-delay="<?php echo $delay; ?>ms">
                            <div class="first-part d-flex align-items-center">
                                <div class="thumbnail">
                                    <img src="images/<?php echo $artist['image']; ?>" alt="<?php echo $artist['name']; ?>">
                                </div>
                                <div class="content-">
                                    <h6><?php echo $artist['name']; ?></h6>
                                    <p><?php echo $artist['bio']; ?></p>
                                </div>
                            </div>
                            <audio preload="auto" controls>
                                <source src="./audios/1768768409_Daylight.mp3">
                            </audio>
                        </div>
                        <?php 
                            $delay += 50;
                        } 
                        ?>

                    </div>
                </div>

                <!-- ***** Popular Artists ***** -->
                <div class="col-12 col-lg-4">
                    <div class="popular-artists-area mb-100">
                        <div class="section-heading text-left mb-50 wow fadeInUp" data-wow-delay="50ms">
                            <p>See what's new</p>
                            <h2>Popular Artist</h2>
                        </div>

                        <?php
                     
                        $popular_result = mysqli_query($conn, "SELECT * FROM artists LIMIT 7");
                        $delay = 100;
                        while($artist = mysqli_fetch_assoc($popular_result)){
                        ?>
                        <!-- Single Artist -->
                        <div class="single-artists d-flex align-items-center wow fadeInUp" data-wow-delay="<?php echo $delay; ?>ms">
                            <div class="thumbnail">
                                <img src="images/<?php echo $artist['image']; ?>" alt="<?php echo $artist['name']; ?>">
                            </div>
                            <div class="content-">
                                <p><?php echo $artist['name']; ?></p>
                            </div>
                        </div>
                        <?php 
                            $delay += 50;
                        } 
                        ?>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ##### Miscellaneous Area End ##### -->

    <!-- ##### Contact Area Start ##### -->
    <section class="contact-area section-padding-100 bg-img bg-overlay bg-fixed has-bg-img" style="background-image: url(./images/concert-2527495_1280.jpg);">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="section-heading white wow fadeInUp" data-wow-delay="100ms">
                        <p>See what's new</p>
                        <h2>Get In Touch</h2>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <!-- Contact Form Area -->
                    <div class="contact-form-area">
                        <form action="send.php" method="post">
                            <div class="row">
                                <div class="col-md-6 col-lg-4">
                                    <div class="form-group wow fadeInUp" data-wow-delay="100ms">
                                        <input type="text" class="form-control" id="name" placeholder="Name">
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-4">
                                    <div class="form-group wow fadeInUp" data-wow-delay="200ms">
                                        <input type="email" class="form-control" id="email" placeholder="E-mail">
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group wow fadeInUp" data-wow-delay="300ms">
                                        <input type="text" class="form-control" id="subject" placeholder="Subject">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group wow fadeInUp" data-wow-delay="400ms">
                                        <textarea name="message" class="form-control" id="message" cols="30" rows="10" placeholder="Message"></textarea>
                                    </div>
                                </div>
                                <div class="col-12 text-center wow fadeInUp" data-wow-delay="500ms">
                                    <button class="btn oneMusic-btn mt-30" type="submit">Send <i class="fa fa-angle-double-right"></i></button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
      </div>
 

    <script src="js/jquery/jquery-2.2.4.min.js"></script>
    <script src="js/bootstrap/popper.min.js"></script>
    <script src="js/bootstrap/bootstrap.min.js"></script>
    <script src="js/plugins/plugins.js"></script>
    <script src="js/active.js"></script>
    
  
</body>
</html>
  <?php
    include ('./includes/footer.php')
    ?>