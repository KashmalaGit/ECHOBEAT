<?php
include('../../includes/db.php');


$fname = $lname = $email = $phone = $message = "";
$fname_err = $lname_err = $email_err = $phone_err = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {

    // First name
    $input_fname = trim($_POST["firstname"]);
    if (empty($input_fname)) {
        $fname_err = "Please enter first name.";
    } elseif (!preg_match("/^[a-zA-Z\s]+$/", $input_fname)) {
        $fname_err = "Please enter valid first name.";
    } else {
        $fname = $input_fname;
    }

    // Last name
    $input_lname = trim($_POST["lastname"]);
    if (empty($input_lname)) {
        $lname_err = "Please enter last name.";
    } elseif (!preg_match("/^[a-zA-Z\s]+$/", $input_lname)) {
        $lname_err = "Please enter valid last name.";
    } else {
        $lname = $input_lname;
    }

    // Email
    $input_email = trim($_POST["email"]);
    if (empty($input_email)) {
        $email_err = "Please enter email.";
    } elseif (!filter_var($input_email, FILTER_VALIDATE_EMAIL)) {
        $email_err = "Invalid email format.";
    } else {
        $email = $input_email;
    }

    // Phone
    $input_phone = trim($_POST["phone"]);
    if (empty($input_phone)) {
        $phone_err = "Please enter phone number.";
    } elseif (!ctype_digit($input_phone)) {
        $phone_err = "Phone must be numeric.";
    } else {
        $phone = $input_phone;
    }

    // Message
    $message = trim($_POST["message"]);

    // Insert if no errors
    if (empty($fname_err) && empty($lname_err) && empty($email_err) && empty($phone_err)) {

        $sql = "INSERT INTO contact_us (`first name`, `last name`, `email`, `phone`, `message`)
                VALUES (?, ?, ?, ?, ? )";

        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "sssss",
                $fname,
                $lname,
                $email,
                $phone,
                $message
            );

            if (mysqli_stmt_execute($stmt)) {
                header("Location: adminpanel.php");
                exit();
            } else {
                echo "Database error.";
            }

            mysqli_stmt_close($stmt);
        }
    }
}
?>





 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Record</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
/* ===== BODY & BACKGROUND ===== */
body {
    background: linear-gradient(135deg,#2b1055,#3c1b7a,#5f3dc4);
    font-family: 'Segoe UI', sans-serif;
    margin: 0;
    padding: 0;
    color: #fff;
}

/* ===== FORM CARD ===== */
.create-wrapper {
    max-width: 700px;
    margin: 60px auto;
    background: #1c0f33;
    padding: 40px;
    border-radius: 16px;
    box-shadow: 0 20px 45px rgba(0,0,0,0.5);
    border: 1px solid rgba(255,255,255,0.1);
}

/* ===== HEADING ===== */
.create-wrapper h2 {
    text-align: center;
    margin-bottom: 10px;
    font-size: 28px;
    font-weight: 700;
    color: #e0d9ff;
    text-shadow: 0 2px 6px rgba(0,0,0,0.5);
}

/* ===== SUBTITLE ===== */
.subtitle {
    text-align: center;
    color: #c3b2ff;
    margin-bottom: 30px;
    font-size: 15px;
}

/* ===== FORM GROUPS ===== */
.form-group {
    margin-bottom: 20px;
}

.form-group label {
    font-weight: 600;
    margin-bottom: 6px;
    color: #c3b2ff;
}

/* ===== INPUTS & TEXTAREA ===== */
.form-control {
    border-radius: 10px;
    padding: 12px 14px;
    border: 1px solid rgba(255,255,255,0.3);
    background: rgba(255,255,255,0.05);
    color: #fff;
    font-size: 16px;
    transition: all 0.3s ease;
}

.form-control::placeholder {
    color: rgba(255,255,255,0.6);
}

.form-control:focus {
    border-color: #7c3aed;
    box-shadow: 0 0 0 3px rgba(124,58,237,0.3);
    background: rgba(255,255,255,0.1);
    color: #fff;
}

/* ===== ERROR STATES ===== */
.is-invalid {
    border-color: #ef4444 !important;
}

.invalid-feedback {
    font-size: 13px;
    color: #ef4444;
}

/* ===== BUTTONS ===== */
.form-actions {
    margin-top: 30px;
    display: flex;
    gap: 15px;
    justify-content: center;
    flex-wrap: wrap;
}

.form-actions .btn {
    padding: 10px 26px;
    border-radius: 30px;
    font-weight: 600;
    min-width: 120px;
    text-align: center;
    transition: all 0.3s ease;
}

.btn-primary {
    background: #7c3aed;
    border: none;
    color: #fff;
}

.btn-primary:hover {
    background: #5b21b6;
    box-shadow: 0 8px 18px rgba(124,58,237,0.35);
}

.btn-secondary {
    background: #4c1d95;
    color: #fff;
    border: none;
}

.btn-secondary:hover {
    background: #2e0854;
    box-shadow: 0 8px 18px rgba(76,29,149,0.35);
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .create-wrapper {
        margin: 30px 15px;
        padding: 30px;
    }

    .form-actions {
        flex-direction: column;
    }

    .form-actions .btn {
        width: 100%;
    }
}
</style>
</head>
<body>


    <div class="create-wrapper">
    <h2>Create Record</h2>
    <p class="subtitle">Please fill this form and submit to add employee record to the database.</p>

    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">

        <div class="form-group">
            <label>First Name</label>
            <input type="text" name="firstname"
                   class="form-control <?php echo (!empty($fname_err)) ? 'is-invalid' : ''; ?>"
                   value="<?php echo htmlspecialchars($fname); ?>">
            <span class="invalid-feedback"><?php echo $fname_err; ?></span>
        </div>

        <div class="form-group">
            <label>Last Name</label>
            <input type="text" name="lastname"
                   class="form-control <?php echo (!empty($lname_err)) ? 'is-invalid' : ''; ?>"
                   value="<?php echo htmlspecialchars($lname); ?>">
            <span class="invalid-feedback"><?php echo $lname_err; ?></span>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email"
                   class="form-control <?php echo (!empty($email_err)) ? 'is-invalid' : ''; ?>"
                   value="<?php echo htmlspecialchars($email); ?>">
            <span class="invalid-feedback"><?php echo $email_err; ?></span>
        </div>

        <div class="form-group">
            <label>Phone No</label>
            <input type="text" name="phone"
                   class="form-control <?php echo (!empty($phone_err)) ? 'is-invalid' : ''; ?>"
                   value="<?php echo htmlspecialchars($phone); ?>">
            <span class="invalid-feedback"><?php echo $phone_err; ?></span>
        </div>

        <div class="form-group">
            <label>Message</label>
            <textarea name="message"
                      class="form-control <?php echo (!empty($message_err)) ? 'is-invalid' : ''; ?>"
                      rows="4"><?php echo htmlspecialchars($message); ?></textarea>
            <span class="invalid-feedback"><?php echo $message_err; ?></span>
        </div>

        <div class="form-actions">
            <input type="submit" name="submit" class="btn btn-primary" value="Submit">
            <a href="adminpanel.php" class="btn btn-secondary">Cancel</a>
        </div>

    </form>
</div>
