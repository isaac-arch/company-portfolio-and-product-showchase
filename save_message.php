<?php
include("config.php");
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    mysqli_query($conn, "INSERT INTO messages(name,email,message,created_at) VALUES('$name','$email','$message',NOW())");
    echo "<!DOCTYPE html><html><head><title>Sent</title></head><body style='font-family:Arial;background:#000;color:#fff;text-align:center;padding:40px;'>
        <h2 style='color:#28A745;'>Message Sent</h2>
        <p style='color:#ccc;'>Thank you, we will get back to you soon.</p>
        <p><a href='contact.php' style='padding:10px 14px;background:#007BFF;color:#fff;border-radius:8px;text-decoration:none;'>Back to Contact</a></p>
    </body></html>";
} else {
    header("Location: contact.php");
    exit();
}
?>