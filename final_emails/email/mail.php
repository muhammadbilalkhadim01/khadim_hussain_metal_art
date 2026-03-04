
<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';



if (isset($_POST['send'])) {
    $nameForm = $_POST['name'];
    $emailForm = $_POST['email'];
    $phoneForm = $_POST['phone'];
    $subjectForm = $_POST['subject'];
    $messageForm = $_POST['message'];


    $mail = new PHPMailer();



    //For Client Server

    // $mail->isSMTP();
    // $mail->Host = 'mail.paramountmedicalcenter.ae';
    // $mail->SMTPAuth = true;
    // $mail->Username = 'test@paramountmedicalcenter.ae';
    // $mail->Password = 'Admin@123!';
    // $mail->SMTPSecure = 'tls';
    // $mail->Port = 465;
    // $mail->setFrom('test@paramountmedicalcenter.ae', 'Paramount');
    // $mail->addAddress('haiderduraiz@gmail.com', 'Duraiz123');



    //For Gmail

    //$mail->isSMTP();
    //$mail->Host = 'smtp.gmail.com';
    //$mail->SMTPAuth = true;
    //$mail->Username = 'singlesolution.email.sender@gmail.com';
    //$mail->Password = 'ynyzwxoiqqvpmjmi';
    //$mail->SMTPSecure = 'tls';
    //$mail->Port = 587;
    //$mail->setFrom('singlesolution.email.sender@gmail.com', 'Ali,Tamoor,Duraiz');
    //$mail->addAddress('haiderduraiz@gmail.com', 'Duraiz123');


    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'singlesolution.email.sender@gmail.com';
    $mail->Password = 'ynyzwxoiqqvpmjmi';
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;
    $mail->setFrom('singlesolution.email.sender@gmail.com', 'SK SuperMarket');
    $mail->addAddress('mubeenmughal003@gmail.com', 'SK SuperMarket');




    $mail->Subject = 'Subject';
    $mail->Body = 'Email';



    $html = file_get_contents('contact.html');

    $html = str_replace('{{name}}', $nameForm, $html);
    $html = str_replace('{{email}}', $emailForm, $html);
    $html = str_replace('{{phone}}', $phoneForm, $html);
    $html = str_replace('{{subject}}', $subjectForm, $html);
    $html = str_replace('{{message}}', $messageForm, $html);
    $mail->msgHTML($html);




    if (!$mail->send()) {
        echo 'Mailer Error: ' . $mail->ErrorInfo;
        echo "<script>location='../../contact.php?status=2'</script>";
    } else {
        echo "<script>location='../../index.php?status=1'</script>";
    }
}

?>