<?php
include('../../includes/db.php');


if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("❌ ID missing hai");
}

$id = (int) $_GET['id'];

$sql = "SELECT `first name`, `last name`, email, phone, message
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
    body {
    background: #f4f6fb;
    font-family: 'Segoe UI', sans-serif;
}

.contact-view {
    max-width: 700px;
    margin: 80px auto;
    background: #ffffff;
    padding: 40px;
    border-radius: 14px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.08);
}

.contact-view h2 {
    text-align: center;
    margin-bottom: 30px;
    color: #2d2d2d;
    font-size: 28px;
}

.detail {
    margin-bottom: 20px;
}

.detail span {
    display: block;
    font-size: 14px;
    font-weight: 600;
    color: #6b7280;
    margin-bottom: 6px;
    text-transform: uppercase;
}

.detail p {
    font-size: 16px;
    color: #111827;
    background: #f9fafb;
    padding: 12px 15px;
    border-radius: 8px;
    border-left: 4px solid #7c3aed;
}

.message-box {
    min-height: 120px;
    line-height: 1.6;
}

.back-btn {
    display: inline-block;
    margin-top: 30px;
    text-decoration: none;
    background: #7c3aed;
    color: #fff;
    padding: 12px 26px;
    border-radius: 30px;
    font-weight: 600;
    transition: 0.3s;
}

.back-btn:hover {
    background: #5b21b6;
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(124,58,237,0.3);
}
</style>
</head>
<body>

<h2>Contact Details</h2>

<p><b>First Name:</b> <?= htmlspecialchars($fname) ?></p>
<p><b>Last Name:</b> <?= htmlspecialchars($lname) ?></p>
<p><b>Email:</b> <?= htmlspecialchars($email) ?></p>
<p><b>Phone:</b> <?= htmlspecialchars($phone) ?></p>
<p><b>Message:</b> <?= htmlspecialchars($message) ?></p>

<a href="adminpanel.php">⬅ Back</a>

</body>
</html>
