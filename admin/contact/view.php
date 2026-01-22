<?php
include('../../includes/db.php');

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("❌ ID missing hai");
}

$id = (int) $_GET['id'];

$sql = "SELECT id, `first name`, `last name`, email, phone, message
        FROM contact_us
        WHERE id = ?";

$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
    die("Prepare failed: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) !== 1) {
    die("❌ Record nahi mila");
}

$row = mysqli_fetch_assoc($result);

$fname   = $row['first name'];
$lname   = $row['last name'];
$email   = $row['email'];
$phone   = $row['phone'];
$message = $row['message'];

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Contact</title>
    <style>
/* ===== BODY & FONT ===== */
body {
    background: linear-gradient(135deg, #2b1055, #3c1b7a, #5f3dc4);
    font-family: 'Segoe UI', sans-serif;
    margin: 0;
    padding: 0;
    color: #fff;
}

/* ===== WRAPPER CARD ===== */
.contact-wrapper {
    max-width: 620px;
    margin: 60px auto;
    background: #1c0f33;
    padding: 35px 40px;
    border-radius: 16px;
    box-shadow: 0 20px 45px rgba(0, 0, 0, 0.5);
    border: 1px solid rgba(255,255,255,0.1);
}

/* ===== HEADING ===== */
.contact-wrapper h2 {
    text-align: center;
    font-size: 28px;
    margin-bottom: 28px;
    color: #e0d9ff;
    font-weight: 700;
    text-shadow: 0 2px 6px rgba(0,0,0,0.5);
}

/* ===== DETAILS ROW ===== */
.contact-wrapper p {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    padding: 12px 0;
    margin: 0;
    border-bottom: 1px solid rgba(255,255,255,0.1);
    font-size: 15px;
}

/* ===== LABEL ===== */
.contact-wrapper p b {
    color: #c3b2ff;
    min-width: 120px;
}

/* ===== VALUE ===== */
.contact-wrapper p span {
    color: #fff;
    text-align: right;
    max-width: 380px;
    word-break: break-word;
}

/* ===== ACTIONS ===== */
.actions {
    margin-top: 32px;
    text-align: center;
}

/* ===== BUTTON BASE ===== */
.btn {
    display: inline-block;
    padding: 10px 26px;
    margin: 6px;
    border-radius: 30px;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
    color: #fff;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(0,0,0,0.3);
}

/* ===== EDIT BUTTON ===== */
.btn-edit {
    background: #7c3aed;
}

.btn-edit:hover {
    background: #5b21b6;
    box-shadow: 0 8px 18px rgba(124, 58, 237, 0.5);
}

/* ===== BACK BUTTON ===== */
.btn-back {
    background: #4c1d95;
}

.btn-back:hover {
    background: #2e0854;
    box-shadow: 0 8px 18px rgba(76, 29, 149, 0.5);
}

/* ===== RESPONSIVE ===== */
@media (max-width: 600px) {
    .contact-wrapper {
        margin: 30px 15px;
        padding: 28px;
    }

    .contact-wrapper p {
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
    }

    .contact-wrapper p span {
        text-align: left;
        max-width: 100%;
    }
}
</style>

</head>
<body>

<div class="contact-wrapper">
    <h2>Contact Details</h2>

    <p><b>First Name:</b> <span><?= htmlspecialchars($fname) ?></span></p>
    <p><b>Last Name:</b> <span><?= htmlspecialchars($lname) ?></span></p>
    <p><b>Email:</b> <span><?= htmlspecialchars($email) ?></span></p>
    <p><b>Phone:</b> <span><?= htmlspecialchars($phone) ?></span></p>
    <p><b>Message:</b> <span><?= htmlspecialchars($message) ?></span></p>

        <div class="actions">
        <a href="edit.php?id=<?= $row['id'] ?>" class=" btn btn-edit">Edit</a>
        <a href="admpanel.php" class="btn btn-back">Back</a>
    </div>
</div>

</body>
</html>
