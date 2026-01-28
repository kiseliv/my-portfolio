<?php
if($_SERVER["REQUEST_METHOD"] == "POST"){

    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);

    $to = "kiselivincent@gmail.com"; // YOUR EMAIL
    $subject = "New Contact Message from Portfolio";

    $body = "
    Name: $name
    Email: $email

    Message:
    $message
    ";

    $headers = "From: $email";

    if(mail($to, $subject, $body, $headers)){
        header("Location: contact.html?success=true");
    } else {
        echo "Message failed to send.";
    }
}
?>
