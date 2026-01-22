<?php
include('../../includes/db.php');


$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM contact_us WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {

    $fname   = $_POST['firstname'];
    $lname   = $_POST['lastname'];
    $email   = $_POST['email'];
    $phone   = $_POST['phone'];
    $message = $_POST['message'];

    $sql = "UPDATE contact_us SET
            `first name`=?,
            `last name`=?,
            email=?,
            phone=?,
            message=?
            WHERE id=?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssssi",
        $fname, $lname, $email, $phone, $message, $id
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: adminpanel.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit</title>
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <style>
      <!DOCTYPE html>
<html>
<head>
    <title>Edit Contact Record</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <style>
    /* ===== BODY & BACKGROUND ===== */
    body {
        background: linear-gradient(135deg, #2b1055, #3c1b7a, #5f3dc4);
        font-family: 'Segoe UI', sans-serif;
        margin: 0;
        padding: 0;
        color: #fff;
    }

    /* ===== FORM CARD ===== */
    .edit-wrapper {
        max-width: 700px;
        margin: 60px auto;
        background: #1c0f33;
        padding: 40px;
        border-radius: 16px;
        box-shadow: 0 20px 45px rgba(0,0,0,0.5);
        border: 1px solid rgba(255,255,255,0.1);
    }

    /* ===== HEADING ===== */
    .edit-wrapper h2 {
        text-align: center;
        margin-bottom: 30px;
        font-size: 28px;
        font-weight: 700;
        color: #e0d9ff;
        text-shadow: 0 2px 6px rgba(0,0,0,0.5);
    }

    /* ===== FORM GROUPS ===== */
    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        font-weight: 600;
        margin-bottom: 6px;
        color: #c3b2ff;
    }

    .form-control {
        width: 100%;
        padding: 12px 14px;
        border-radius: 10px;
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

    /* ===== BUTTONS ===== */
    .form-actions {
        margin-top: 30px;
        display: flex;
        gap: 15px;
        justify-content: center;
        flex-wrap: wrap;
    }

    .btn {
        padding: 10px 26px;
        border-radius: 30px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        min-width: 120px;
    }

    .btn-primary {
        background: #7c3aed;
        color: #fff;
        border: none;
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
        .edit-wrapper {
            margin: 30px 15px;
            padding: 30px;
        }

        .form-actions {
            flex-direction: column;
        }

        .form-actions .btn {
            width: 100%;
            text-align: center;
        }
    }
    </style>

</head>
<body>
    <div class="edit-wrapper">
    <form method="POST">
        <h2>Edit Record</h2>

        <div class="form-group">
            <label>First Name</label>
            <input type="text" name="firstname" value="<?= htmlspecialchars($row['first name']) ?>" class="form-control">
        </div>

        <div class="form-group">
            <label>Last Name</label>
            <input type="text" name="lastname" value="<?= htmlspecialchars($row['last name']) ?>" class="form-control">
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($row['email']) ?>" class="form-control">
        </div>

        <div class="form-group">
            <label>Phone</label>
            <input type="text" name="phone" value="<?= htmlspecialchars($row['phone']) ?>" class="form-control">
        </div>

        <div class="form-group">
            <label>Message</label>
            <textarea name="message" class="form-control" rows="4"><?= htmlspecialchars($row['message']) ?></textarea>
        </div>

        <div class="form-actions">
            <button type="submit?id=<?= $row['id'] ?>" name="update" class="btn btn-primary">Update</button>
            <a href="adminpanel.php?id=<?= $row['id'] ?>" class="btn btn-secondary">Cancel</a>

        </div>
    </form>
</div>

</body>
</html>