<?php
include('includes/nav.php');?>
<?php
include('includes/db.php');


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require './vendor/autoload.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Sanitize & validate
    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $date  = $_POST['date'] ?? '';
    $time  = $_POST['time'] ?? '';
    $event = $_POST['events'] ?? '';

    if (empty($name) || empty($email) || empty($date) || empty($time) || empty($event)) {
        die("<script>alert('All fields are required'); history.back();</script>");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("<script>alert('Invalid email address'); history.back();</script>");
    }

    // Insert booking
    $sql = "INSERT INTO booking_us (name, email, booking_date, booking_time, event_type)
            VALUES (?, ?, ?, ?, ?)";

    if ($stmt = mysqli_prepare($conn, $sql)) {

        mysqli_stmt_bind_param($stmt, "sssss", $name, $email, $date, $time, $event);

        if (mysqli_stmt_execute($stmt)) {

            try {
                /* ========== USER EMAIL ========== */
                $mail = new PHPMailer(true);
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'saamiashykh@gmail.com';
                $mail->Password   = 'gcci lcel jlvz viih'; // App Password
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port       = 587;

                $mail->setFrom('saamiashykh@gmail.com', 'Your Company Name');
                $mail->addAddress($email, $name);

                $mail->isHTML(true);
                $mail->Subject = 'Booking Confirmation';
                $mail->Body = "
                    <h2>Booking Confirmed 🎉</h2>
                    <p>Hi <b>$name</b>,</p>
                    <p>Your booking has been confirmed.</p>
                    <p>
                        <b>Event:</b> $event<br>
                        <b>Date:</b> $date<br>
                        <b>Time:</b> $time
                    </p>
                    <p>We look forward to serving you.</p>
                ";

                $mail->send();

                /* ========== ADMIN EMAIL ========== */
                $adminMail = new PHPMailer(true);
                $adminMail->isSMTP();
                $adminMail->Host       = 'smtp.gmail.com';
                $adminMail->SMTPAuth   = true;
                $adminMail->Username   = 'saamiashykh@gmail.com';
                $adminMail->Password   = 'gcci lcel jlvz viih';
                $adminMail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $adminMail->Port       = 587;

                $adminMail->setFrom('saamiashykh@gmail.com', 'Booking System');
                $adminMail->addAddress('saamiashykh@gmail.com');

                $adminMail->isHTML(true);
                $adminMail->Subject = 'New Booking Received';
                $adminMail->Body = " 
                
                    <h2>Booking Confirmed 🎉</h2>
                    <p>Hi <b>$name</b>,</p>
                    <p>Your booking has been confirmed.</p>
                    <p>
                        <b>Event:</b> $event<br>
                        <b>Date:</b> $date<br>
                        <b>Time:</b> $time
                    </p>
                    <p>We look forward to serving you.</p>
                ";

                $adminMail->send();

                echo "<script>
                    alert('Booking successful! Confirmation email sent.');
                    window.location='bookingww.php';
                </script>";

            } catch (Exception $e) {
                echo "<script>
                    alert('Booking saved, but email failed.');
                    window.location='booking.php';
                </script>";
            }

        } else {
            echo "Database Error: " . mysqli_error($conn);
        }

        mysqli_stmt_close($stmt);
    }

    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
       /* Global Reset */
       * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', 'Archivo Narrow', sans-serif;
}

/* ===== BODY ===== */
body {
    min-height: 100vh;
    background: radial-gradient(circle at top, #4b1c6d, #14001f);
    color: #fff;
    font-size: 14px;
}

/* ===== WRAPPER ===== */
.page-wrapper {
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
}

/* ===== CARD ===== */
.booking-card {
    width: 380px;
    padding: 45px 35px;
    background: linear-gradient(
        135deg,
        rgba(255,255,255,0.12),
        rgba(255,255,255,0.03)
    );
    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);
    border-radius: 22px;
    box-shadow:
        0 20px 50px rgba(124,58,237,0.45),
        inset 0 0 30px rgba(255,255,255,0.05);
    animation: popIn 0.8s ease;
}

/* ===== HEADING ===== */
.booking-card h1 {
    text-align: center;
    margin-bottom: 8px;
    font-size: 32px;
    background: linear-gradient(45deg, #e7c6ff, #3f0b69);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.subtitle {
    text-align: center;
    font-size: 15px;
    opacity: 0.85;
    margin-bottom: 32px;
}

/* ===== FORM FIELDS ===== */
.field {
    position: relative;
    margin-bottom: 24px;
}

.field input,
.field select {
    width: 100%;
    padding: 14px 16px;
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.35);
    border-radius: 12px;
    color: #fff;
    font-size: 14px;
    outline: none;
    transition: all 0.35s ease;
}

.field select option {
    color: #000;
}

/* ===== FOCUS EFFECT ===== */
.field input:focus,
.field select:focus {
    border-color: #220f38;
    box-shadow: 0 0 0 2px rgba(199,125,255,0.35);
    background: rgba(255,255,255,0.08);
}

/* ===== FLOATING LABEL ===== */
.field span {
    position: absolute;
    left: 14px;
    top: 14px;
    font-size: 13px;
    color: #ddd;
    pointer-events: none;
    transition: all 0.3s ease;
}

.field input:focus + span,
.field input:valid + span,
.field select:focus + span,
.field select:valid + span {
    top: -9px;
    font-size: 11px;
    color: #f2c9ff;
    background: linear-gradient(135deg, #1b0036, #3a0a6a);
    padding: 0 8px;
    border-radius: 6px;
}

/* ===== ROW ===== */
.row {
    display: flex;
    gap: 14px;
}

/* ===== BUTTON ===== */
button {
    width: 100%;
    padding: 15px;
    background: linear-gradient(135deg, #c77dff, #7b2cbf);
    border: none;
    border-radius: 35px;
    font-weight: 600;
    cursor: pointer;
    margin-top: 14px;
    color: #fff;
    font-size: 16px;
    letter-spacing: 0.5px;
    transition: all 0.35s ease;
    box-shadow: 0 10px 25px rgba(124,58,237,0.45);
}

button:hover {
    transform: translateY(-2px) scale(1.04);
    box-shadow: 0 15px 35px rgba(124,58,237,0.65);
}

/* ===== SOUND TOGGLE ===== */
.sound-toggle {
    text-align: center;
    margin-top: 18px;
    font-size: 14px;
    opacity: 0.85;
}

.sound-toggle input[type="checkbox"] {
    accent-color: #c77dff;
    cursor: pointer;
}

/* ===== ANIMATION ===== */
@keyframes popIn {
    from {
        opacity: 0;
        transform: scale(0.88) translateY(20px);
    }
    to {
        opacity: 1;
        transform: scale(1) translateY(0);
    }
}

/* ===== RESPONSIVE ===== */
@media (max-width: 450px) {
    .booking-card {
        width: 92%;
        padding: 35px 25px;
    }

    .booking-card h1 {
        font-size: 27px;
    }

    button {
        font-size: 15px;
        padding: 13px;
    }
}





      </style>
</head>
<body>

<div class ="page-wrapper">
<div class="booking-card">
    <h1> Booking</h1>
    <p class="subtitle">Reserve your experience</p>

    <form action="booking.php" method="POST" onsubmit="validateForm()">

        <div class="field">
            <input type="text" name="name" id="n1" required>
            <span>Full Name</span>
        </div>

        <div class="field">
            <input type="email" name="email" id="n2" required>
            <span>Email Address</span>
        </div>

       
            <div class="field">
                <input type="date" name="date"  id="n3"required>
                <span>Date</span>
            </div>

            <div class="field">
                <input type="time" name="time" id="n4" required>
                <span>Time</span>
            </div>
       

        <div class="field">
            <select name="events"  id="n5" required>
                <option value="events" disabled selected></option>
                <option>Live Performance</option>
                <option>Concert</option>
                <option>Private Event</option>
                <option>Corporate Event</option>
                <option>Original Music Showcase</option>
                  <option>Band Performance</option>
              
            </select>
            <span>Booking Type</span>
        </div>

        <button type="submit" onclick="playclick()">Book Now</button>
    </form>

    <div class="sound-toggle">
        <input type="checkbox" id="soundToggle" checked>
        <label for="soundToggle">🔊 Sound</label>
    </div>
</div>

<audio id="clickSound" src="sound/click.mp3"></audio>
<audio id="successSound" src="sound/success.mp3"></audio>
 </div>


<script>
    function soundOn() {
    return document.getElementById("soundToggle").checked;
}

function playClick() {
    if (soundOn()) {
        document.getElementById("clickSound").play();
    }
}

function playSuccess() {
    if (soundOn()) {
        document.getElementById("successSound").play();
    }
}

function validateForm() {
    const name  = document.getElementById("n1").value.trim();
    const email = document.getElementById("n2").value.trim();
    const  = document.getElementById("n3").value.trim();
   const events = document.getElementById("n4").value.trim();


    const nameRegex  = /^[A-Za-z ]{3,40}$/;
    const emailRegex = /^[\w\-\.]+@([\w\-]+\.)+[\w\-]{2,4}$/;
    const phoneRegex = /^[0-9]{10}$/;

    if (!nameRegex.test(name)) {
        alert("Name must contain only letters (3–40 chars)");
        return false;
    }

   else if (!emailRegex.test(email)) {
        alert("Invalid email address");
        return false;
    }

   else if (!phoneRegex.test(phone)) {
        alert("Phone number must be 10 digits");
        return false;
    }

    return true; // submit allowed
}

</script>

<?php
    include ('includes/footer.php')
    ?>
</body>
</html>