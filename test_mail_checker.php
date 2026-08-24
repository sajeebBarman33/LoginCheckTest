<?php
$to="ar.ripon@apexfootwerltd.com";
$cc = "sajeeb.kumar@apexfootwearltd.com";
$subject = "Test Lab Test Email";
$message = "This is test mail from test lab";
sendEmail($to,$cc,$subject,$message);
function sendEmail($to,$cc,$subject,$message){
    require_once 'PHPMailer/src/phpmailer.php';
    require_once 'PHPMailer/src/smtp.php';
    require_once 'PHPMailer/src/Exception.php';

// Create a new PHPMailer instance
$mail = new PHPMailer\PHPMailer\PHPMailer;

// Set up SMTP
$mail->isSMTP();
$mail->Host = 'mail.apexfootwearltd.com'; // Your SMTP server
$mail->SMTPAuth = true;
$mail->Username = 'unit1-testlab@apexfootwearltd.com'; // SMTP username
$mail->Password = '12345@6apx'; // SMTP password
$mail->SMTPSecure = 'ssl'; // Enable TLS encryption, `ssl` also accepted
$mail->Port = 465; // TCP port to connect to

// Set up email
$mail->setFrom('unit1-testlab@apexfootwearltd.com', 'Test lab System');


$mail->addAddress($to);
//$mail->addCC($cc);
$ccRecipients = explode(',', $cc);
    foreach ($ccRecipients as $ccRecipient) {
        $mail->addCC(trim($ccRecipient));
    }
$mail->isHTML(true); // Set email format to HTML
$mail->Subject = $subject;
$mail->Body =$message;

// Send the email
if (!$mail->send()) {
    echo 'Message could not be sent.';
    echo 'Mailer Error: ' . $mail->ErrorInfo;
} else {
    echo 'Message has been sent';
}
}