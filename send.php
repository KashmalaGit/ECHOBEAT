<?php
if(isset($_POST['send'])){

    $name    = htmlspecialchars($_POST['name']);
    $email   = htmlspecialchars($_POST['email']);
    $subject = htmlspecialchars($_POST['subject']);
    $message = htmlspecialchars($_POST['message']);

    $to = "kashmalamehmood112@gmail.com"; // 👉 apna email yahan likho

    $headers  = "From: ".$name." <".$email.">\r\n";
    $headers .= "Reply-To: ".$email."\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";

    $body = "
        <h3>New Contact Message</h3>
        <p><strong>Name:</strong> $name</p>
        <p><strong>Email:</strong> $email</p>
        <p><strong>Subject:</strong> $subject</p>
        <p><strong>Message:</strong><br>$message</p>
    ";

    if(mail($to, $subject, $body, $headers)){
        echo "<script>alert('Message sent successfully');window.history.back();</script>";
    } else {
        echo "<script>alert('Message sending failed');window.history.back();</script>";
    }
}
?>
