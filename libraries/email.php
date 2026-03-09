<?php

//Import PHPMailer classes into the global namespace
//These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

//Load Composer's autoloader

require 'PHPMailer/PHPMailer-master/src/Exception.php';
require 'PHPMailer/PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer/PHPMailer-master/src/SMTP.php';
//Create an instance; passing `true` enables exceptions
$mail = new PHPMailer(true);

function send_mail_contact($sent_to_email, $sent_to_fullname, $subject, $content, $option = [])
{
    global $config;
    $config_email = $config['email_contact'];
    $mail = new PHPMailer(true);

    try {
        //Server settings
        $mail->SMTPDebug = 0;                      //Enable verbose debug output
        $mail->isSMTP();                                            //Send using SMTP
        $mail->Host = $config_email['smtp_host'];                     //Set the SMTP server to send through
        $mail->SMTPAuth = true;                                   //Enable SMTP authentication
        $mail->Username = $config_email['smtp_user'];                     //SMTP username
        $mail->Password = $config_email['smtp_pass'];                               //SMTP password
        $mail->SMTPSecure = $config_email['stmp_secure'];        //Enable implicit TLS encryption
        $mail->Port = $config_email['smtp_port'];                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`
        $mail->CharSet = "UTF-8";
        
        //Recipients
        $mail->setFrom($config_email['smtp_user'], $config_email['smtp_fullname']);
        $mail->addAddress($sent_to_email, $sent_to_fullname);
        $mail->addReplyTo($config_email['smtp_user'], $config_email['smtp_fullname']);
        //Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $content;

        $mail->send();
    } catch (Exception $e) {
        echo "Email not sent. Detailed error: {$mail->ErrorInfo}";
    }
}

function send_mail_trialreg($sent_to_email, $sent_to_fullname, $subject, $content, $option = [])
{
    global $config;
    $config_email = $config['email_trialreg'];
    $mail = new PHPMailer(true);

    try {
        //Server settings
        $mail->SMTPDebug = 0;                      //Enable verbose debug output
        $mail->isSMTP();                                            //Send using SMTP
        $mail->Host = $config_email['smtp_host'];                     //Set the SMTP server to send through
        $mail->SMTPAuth = true;                                   //Enable SMTP authentication
        $mail->Username = $config_email['smtp_user'];                     //SMTP username
        $mail->Password = $config_email['smtp_pass'];                               //SMTP password
        $mail->SMTPSecure = $config_email['stmp_secure'];        //Enable implicit TLS encryption
        $mail->Port = $config_email['smtp_port'];                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`
        $mail->CharSet = "UTF-8";
        
        //Recipients
        $mail->setFrom($config_email['smtp_user'], $config_email['smtp_fullname']);
        $mail->addAddress($sent_to_email, $sent_to_fullname);
        $mail->addReplyTo($config_email['smtp_user'], $config_email['smtp_fullname']);
        //Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $content;

        $mail->send();
    } catch (Exception $e) {
        echo "Email not sent. Detailed error: {$mail->ErrorInfo}";
    }
}

