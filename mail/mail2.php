<?php
$email='sales@dynamicsorter.in';
$name = htmlspecialchars(trim($_POST['name']));
$email2 = htmlspecialchars(trim($_POST['email']));
$phone = htmlspecialchars(trim($_POST['phone']));
$subject = 'leadFromWebsite';
$message = htmlspecialchars(trim($_POST['message']));

$email_message = "
Name: $name
Email: $email2
Phone: $phone
Subject: $subject
Message: $message
";

// Set email headers
$headers = "From: $email\r\n";
$headers .= "Reply-To: $email\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

// Send the email
$to = "Sales@Dynamicsorter.in";
$mail_sent = mail($to, "New Message: $subject", $email_message, $headers);

// Redirect to success page or handle error
if ($mail_sent) {
    header("Location: ../mail-success.html");
} else {
    header("Location: ../mail-failure.html");
}
exit;
?>
