<?php
session_start();
$_SESSION['vc'] = rand(100000, 999999);
//Import PHPMailer classes into the global namespace
//These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

//Load Composer's autoloader
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
//Create an instance; passing `true` enables exceptions
$mail = new PHPMailer(true);

try {
    //Server settings
    $mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
    $mail->isSMTP();                                            //Send using SMTP
    $mail->Host       = 'mail.aaronzeinali.com';                     //Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
    $mail->Username   = 'support@aaronzeinali.com';                     //SMTP username
    $mail->Password   = 'awF(3tRa}Y58';                               //SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
    $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

    //Recipients
    $c_email = $_SESSION['email'];
    $c_name = $_SESSION['cname'];
    $mail->setFrom('support@aaronzeinali.com', 'Aaron Zeinali');
    $mail->addAddress($c_email, $c_name);     //Add a recipient
    $mail->addAddress($c_email);               //Name is optional

    //Attachments


    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = 'Verfication code';
    $mail->Body    = "
    <!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <style>
        div{
            text-align: center;
        }
        div button{
            border: none;
            border-radius: 3px;
            padding: 15px 25px;
            background-color: green;
            color: white;
            font-size: 18px;
        }
    </style>
</head>
<body>
    <div>
        <h2>Your authentication code</h2>
        <button>
            " .$_SESSION['vc']. "
        </button>
        <br>
        <p>Have a good time</p>
    </div>
</body>
</html>
    ";
    $mail->AltBody = $_SESSION['vc'];
    $mail->SMTPDebug  = SMTP::DEBUG_OFF;
        
    $mail->send();
    header("Location: ../Signup/authentication");
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
