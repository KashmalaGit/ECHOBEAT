<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EchoBeat Footer Example</title>
    <link rel="icon" type="image/png" href="images/Icon.png">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #1b102d;
            color: white;
        }

        /* Footer Styles */
        .universal-footer {
            background: ;
            color: #f3e8ff;
            padding: 40px 0 20px;  
            font-size: 14px;
            width: 100%;
            position: relative;
        }

        .footer-container {
            max-width: 1100px;
            margin: auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 30px;
            flex-wrap: wrap; /* Responsive */
        }

        .footer-brand {
            flex: 1;
            min-width: 200px;
        }

        .footer-logo {
            max-width: 160px; /* Logo size */
            height: auto;
            display: block;
            margin-bottom: 10px;
        }

        .footer-description {
            font-size: 14px;
            color: #adb5bd;
            max-width: 220px;
            line-height: 1.5;
        }

        .footer-links,
        .footer-social {
            flex: 1;
            min-width: 150px;
        }

        .footer-links h4,
        .footer-social h4 {
            font-size: 16px;
            margin-bottom: 10px;
            color: white;
        }

        .footer-links ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-links ul li {
            margin-bottom: 6px;  
        }

        .footer-links ul li a {
            color: #c4b5fd;
            text-decoration: none;
            font-size: 14px;
        }

        .footer-links ul li a:hover {
            color: #ac90e4ff;
        }

        .footer-social .social-icons a {
            color: white;
            font-size: 18px;  
            margin-right: 10px;
            text-decoration: none;
        }

        .footer-bottom {
            text-align: center;
            margin-top: 25px;
            padding-top: 10px;
            border-top: 1px solid #2a1f3d;
            font-size: 13px;
            color: #c4b5bd;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .footer-container {
                flex-direction: column;
                align-items: flex-start;
            }

            .footer-links,
            .footer-social,
            .footer-brand {
                margin-bottom: 20px;
            }
        }
    </style>
</head>
<body>

<footer class="universal-footer">
  <div class="footer-container">

    <!-- Logo + Description -->
    <div class="footer-brand">
      <a href="index.php">
        <img src="./images/Logo.png" alt="ECHOBEAT" class="footer-logo">
      </a>
      <p class="footer-description">
        EchoBeat is your ultimate destination for discovering, streaming, and feeling music beyond limits.
      </p>
    </div>

    <!-- Quick Links -->
    <div class="footer-links">
      <h4>Quick Links</h4>
      <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="events.php">Events</a></li>
        <li><a href="Videoalbum.php">Video Albums</a></li>
        <li><a href="Audio_Album.php">Audio Albums</a></li>
        <li><a href="contactus.php">Contact</a></li>
        <li><a href="booking.php">Booking</a></li>
      </ul>
    </div>

    <!-- Social Links -->
    <div class="footer-social">
      <h4>Follow Us</h4>
      <div class="social-icons">
        <a href="https://www.facebook.com/"><i class="fab fa-facebook-f"></i></a>
        <a href="https://x.com/"><i class="fab fa-twitter"></i></a>
        <a href="https://www.instagram.com/"><i class="fab fa-instagram"></i></a>
        <a href="https://www.linkedin.com/home"><i class="fab fa-linkedin-in"></i></a>
      </div>
    </div>

  </div>

  <div class="footer-bottom">
    <p>© 2026 EchoBeat | All Rights Reserved</p>
  </div>
</footer>

</body>
</html>
