<?php

require 'class.phpmailer.php';

$mail = new PHPMailer;

$mail->IsSMTP();                                      // Set mailer to use SMTP
$mail->Host = 'mail.webinfosoft.com';                 // Specify main and backup server
$mail->Port = 2525;                                    // Set the SMTP port
$mail->SMTPAuth = true;                               // Enable SMTP authentication
$mail->Username = 'maildb@webinfosoft.com';                // SMTP username
$mail->Password = '*Lqr0fuwzA9W';                  // SMTP password
$mail->SMTPSecure = 'plain';                            // Enable encryption, 'ssl' also accepted

$mail->From = 'maildb@webinfosoft.com';
$mail->FromName = 'DBC';
$mail->AddAddress('rajesh@dailybreadinc.com', 'RajeshKumar M');  // Add a recipient
//$mail->AddAddress('arunkumar@dailybreadinc.com');               // Name is optional
//$mail->AddAddress('asolomon@dailybreadinc.com');

$mail->IsHTML(true);                                  // Set email format to HTML

$mail->Subject = 'Mail Sending Testing Process';
$mail->Body    = '<strong>Hi !</strong>';
$mail->Body    .= 'Testing..........';
//$mail->AltBody = 'Testing..........';

if(!$mail->Send()) {
   echo 'Message could not be sent.';
   echo 'Mailer Error: ' . $mail->ErrorInfo;
   exit;
}

echo 'Message has been sent';