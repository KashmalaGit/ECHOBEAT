<?php
session_start();

$admin_email = "admin@example.com";
$admin_password = "strong123";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($email === $admin_email && $password === $admin_password) {
        $_SESSION['is_admin'] = true;
        $_SESSION['admin_email'] = $email;
        header("Location: dashboard.php");
        exit();
    } else {
        echo "<script>alert('Invalid credentials!'); window.location.href='adminauth.php';</script>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Animate.css -->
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
          max-width: 900px;
          width: 100%;
          height:400px;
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
          height:400px;
        }
    </style>
</head>

<body>

<div class="container main-content">
  <div class="row g-4 align-items-center">

    <!-- Image -->
    <div class="col-lg-6 text-center animate__animated animate__fadeInLeft">
 <img src="http://localhost/ECHOBEAT/images/Gemini_Generated_Image_vm6k2evm6k2evm6k.png" class="login-image" alt="Login">


    </div>

    <!-- Login Form -->
    <div class="col-lg-6 animate__animated animate__fadeInRight">
      <div class="auth-card">
        <h2>Admin Login</h2>

        <form method="POST" action="adminauth.php">
          <div class="mb-3">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>

          <button type="submit" class="btn btn-custom w-100">Login</button>
        </form>

      </div>
    </div>

  </div>
</div>

</body>
</html>
