<?php
include ('includes/db.php');

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    
    if (empty($name) || empty($email) || empty($password) || empty($confirm)) {
        echo "<script>alert('All fields are required');</script>";
        exit;
    }

  
    if (strlen($name) < 3) {
        echo "<script>alert('Name must be at least 3 characters');</script>";
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Invalid email format');</script>";
        exit;
    }

 
    if (strlen($password) < 8) {
        echo "<script>alert('Password must be at least 8 characters');</script>";
        exit;
    }

   
    if ($password !== $confirm) {
        echo "<script>alert('Passwords do not match');</script>";
        exit;
    }


    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

  
    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO users (name, email, password) VALUES (?, ?, ?)"
    );

    mysqli_stmt_bind_param($stmt, "sss", $name, $email, $hashedPassword);

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>
                alert('Registration successful');
                window.location.href='login.php';
              </script>";
    } else {
        echo "<script>alert('Email already exists');</script>";
    }

    mysqli_stmt_close($stmt);
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Create Account</title>
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <style>
   :root {
          --primary-color: #9f7aea;
          --primary-dark: #6b46c1;
          --secondary-color: #b794f4;
          --dark-bg: #12091f;
          --darker-bg: #0b0415;
          --text-light: #f3e8ff;
          --text-muted: #c4b5fd;
          --border-color: #2a1f3d;
          --card-bg: #1b102d;
          --accent-color: #7c3aed;
        }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      background-color: #2a1f3d;
      color: var(--text-light);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
     
    }

    body::after {
      content: "";
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, 0.75);
      z-index: -1;
    }

    .signup-container {
      display: grid;
      grid-template-columns: 1fr 1.2fr;
      background: var(--card-bg);
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 0 25px rgba(230, 57, 70, 0.4);
      max-width: 1000px;
      margin:auto;
      width: 100%;
    }

    .signup-image {
      background: url('./images/Gemini_Generated_Image_vm6k2evm6k2evm6k.png') no-repeat center/cover;
    }

    .signup-form {
      padding: 2rem 3rem;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .signup-form h2 {
      color: var(--primary-color);
      text-align: center;
      margin-bottom: 1rem;
    }

    .signup-form p {
      text-align: center;
      margin-bottom: 1.5rem;
    }

    .signup-form p a {
      color: var(--primary-color);
      text-decoration: none;
    }

    .signup-form p a:hover {
      text-decoration: underline;
    }
.form-group {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1rem;

  max-width: 900px;   /* yahan width control karo */
  width: 100%;
  margin: 1rem auto;  /* auto = center, left nahi jayega */
}


    input {
      width: 100%;
      padding: 12px;
      border-radius: 8px;
      border: 1px solid #555;
      background: var(--dark-bg);
      color: var(--text-light);
    }

    input:focus {
      border: 1px solid var(--primary-color);
      box-shadow: 0 0 10px rgba(230, 57, 70, 0.3);
      outline: none;
    }

    .signup-form button {
      padding: 12px;
      border: none;
      border-radius: 8px;
      background: var(--primary-color);
      color: #23142cff;
      font-weight: bold;
      transition: 0.3s;
      width:100%;
    }

    .signup-form button:hover {
      background: var(--primary-dark);
      box-shadow: 0 0 15px rgba(33, 17, 34, 0.5);
    }
    .back-btn {
      position: absolute;
      top: 20px;
      left: 20px;
      text-decoration: none;
      font-size: 28px;
      font-weight: bold;
      color: white;
      background-color: rgba(0, 0, 0, 0.4);
      padding: 5px 12px;
      border-radius: 50%;
      transition: 0.3s ease;
    }

    .back-btn:hover {
      background-color: rgba(0, 0, 0, 0.6);
      color: #ffd54f;
    }

  
    @media (max-width: 850px) {
      .signup-container {
        grid-template-columns: 1fr;
      }

      .signup-image {
        height: 200px;
      }

      .signup-form {
        padding: 2rem;
      }
    }
  </style>
</head>

<body>

 <a href="index.php" class="back-btn">&times;</a>
<div class="signup-container animate__animated animate__fadeInDown animate__slow animate__delay-1s">

    <div class="signup-image" ></div>
    <div class="signup-form">
      <h2>Sign Up</h2>
      <p>Already have an account? <a href="login.php">Log in</a></p>
      <form id="signupForm" method="POST">
        <div class="form-group">
      
          <input type="text" id="username" name="name" placeholder="Username" required>
          <input type="email" id="email" name="email"placeholder="Email" required>

        </div>
        <div class="form-group">
       
        </div>
        <div class="form-group">
          <input type="password" id="password"name="password" placeholder="Password" required>
          <input type="password" id="confirmPassword"name="confirm_password" placeholder="Confirm Password" required>
        </div>
          <div class="form-group">
       
       
        </div>
        <button type="submit">Sign Up</button>
      </form>
    </div>
  </div>
</body>
</html>
