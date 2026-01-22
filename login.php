<?php
include ('includes/db.php');
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        echo "<script>alert('Please fill all fields');</script>";
        exit;
    }

    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['email']   = $row['email'];
            $_SESSION['name']    = $row['name'];

            echo "<script>
                    alert('✔ Login successful!');
                    window.location.href='index.php';
                  </script>";
            exit;
        } else {
            echo "<script>alert('Incorrect password');</script>";
        }
    } else {
        echo "<script>alert('Email not registered');</script>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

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

        body {
          background-color: #2a1f3d;
          font-family: Arial, sans-serif;
          color: var(--text-light);
          display: flex;
          min-height: 100vh;
        }

        .main-content {
          flex: 1;
          display: flex;
          justify-content: center;
          align-items: center;
          padding: 40px;
        }

        .auth-card {
          background: var(--card-bg);
          border-radius: 18px;
          padding: 40px;
          box-shadow: 0 0 20px rgba(124, 58, 237, 0.4);
        }

        .auth-card h2 {
          color: var(--primary-color);
          text-align: center;
          margin-bottom: 25px;
        }

        .form-control {
          background: var(--dark-bg);
          border: 1px solid var(--border-color);
          color: var(--text-light);
        }

        .form-control::placeholder {
          color: var(--text-muted);
        }

        .form-control:focus {
          border-color: var(--primary-color);
          box-shadow: none;
        }

        .btn-custom {
          background: var(--primary-color);
          border: none;
          color: #fff;
          font-weight: bold;
          
        }

        .btn-custom:hover {
          background: var(--primary-dark);
        }

        .login-image {
          max-width: 100%;
          border-radius: 15px;
          height: 420px;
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

    </style>
</head>

<body>
 <a href="index.php" class="back-btn">&times;</a>
<div class="container main-content">
  <div class="row g-4 align-items-center">


    <div class="col-lg-6 text-center animate__animated animate__fadeInLeft">
      <img src="./images/audio-7276511_1280.jpg" class="login-image" alt="Login">
    </div>

    <div class="col-lg-6 animate__animated animate__fadeInRight">
      <div class="auth-card">
        <h2> Login</h2>

        <form method="POST" action="login.php">
          <div class="mb-3">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>

          <button type="submit" class="btn btn-custom w-100">Login</button>
         
              <p class="mt-3 text-center">Don’t have an account?
                <a href="signup.php" style="color:var(--primary-color);">Sign Up</a>
              </p>
        </form>

      </div>
    </div>

  </div>
</div>
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
     
      (() => {
        'use strict'
        const form = document.getElementById('loginForm');
        form.addEventListener('submit', event => {
          if (!form.checkValidity()) {
            event.preventDefault()
            event.stopPropagation()
          } else {
            event.preventDefault();
            alert("Login Successfully!");
            window.location.href = "index.html"; // redirect to homepage
          }
          form.classList.add('was-validated')
        }, false)
      })()
</body>
</html>
