<?php 

require '../phpmailer/src/PHPMailer.php';
require '../phpmailer/src/Exception.php';
require '../phpmailer/src/SMTP.php';

include '../conn.php';

function email($mailTo, $subject, $body){

    try {

        $mail = new phpmailer\phpmailer\PHPMailer();
        
        $mail->SMTPDebug = 0;
    
        $mail->isSMTP();
    
        $mail->Host = "place your mail host here";
    
        $mail->SMTPAuth = true;
    
        $mail->Username = "place your mail username here";
        $mail->Password = "place your mail password here";
    
        $mail->Port = "587";
        
        $mail->setFrom('your preferred email here');
        $mail->From = 'your preferred email here';
        $mail->addAddress($mailTo);
    
        $mail->addEmbeddedImage('../assets/logo.png', "logo");
    
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $body;
    
        $mail->send();
    
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";

        header("Location: login.php?email=notexist");
        exit;
    }    

}

if(isset($_GET["sendverif"])){

    $email = $_GET["sendverif"];

    $code = substr(number_format(time() * rand(), 0, '', ''), 0, 4);

    $update = "UPDATE `accounts` SET `code`='$code' WHERE `email`='$email'";
    $result = mysqli_query($conn, $update);

    if($result){
        $mailTo = $email;
        $body =
        '
        <p style="text-align: center;"><img src="cid:logo" width="100px"></p>
        Here is your verification code: <h3> '. $code .' </h3>
        ';

        $subject = 'Verification Code - FRS';

        // echo $email;

        $_SESSION["email"] = $email;

        email($mailTo, $subject, $body);


        header("Location: ../loginreg/log-verif.php");
        $_SESSION["sent"] = true;
        exit;

    }else{
        header("Location: login.php?error=true");
        exit;
    }
}

if(isset($_GET["resend"])){

    $email = $_SESSION["email"];

    $code = substr(number_format(time() * rand(), 0, '', ''), 0, 4);

    $update = "UPDATE `accounts` SET `code`='$code' WHERE `email`='$email'";
    $result = mysqli_query($conn, $update);

    if($result){
        $mailTo = $email;
        $body =
        '
        <p style="text-align: center;"><img src="cid:logo" width="100px"></p>
        Here is your verification code: <h3> '. $code .' </h3>
        ';

        $subject = 'Verification Code - FRS';

        email($mailTo, $subject, $body);


        header("Location: ../loginreg/log-verif.php?resend");
        exit;

    }else{
        header("Location: login.php?error=true");
        exit;
    }
}

if(isset($_GET["resend1"])){

    $email = $_SESSION["email"];

    $code = substr(number_format(time() * rand(), 0, '', ''), 0, 6);

    $update = "UPDATE `accounts` SET `code`='$code' WHERE `email`='$email'";
    $result = mysqli_query($conn, $update);

    if($result){
        $mailTo = $email;
        $body =
        '
        <p style="text-align: center;"><img src="cid:logo" width="100px"></p>
        Here is your verification code: <h3> '. $code .' </h3>
        ';

        $subject = 'Verification Code - FRS';

        email($mailTo, $subject, $body);


        header("Location: ../loginreg/reg-verif.php?resend1");
        exit;

    }else{
        header("Location: login.php?error=true");
        exit;
    }
}

if(isset($_GET["regverif"])){

    $email = $_GET["regverif"];

    $code = substr(number_format(time() * rand(), 0, '', ''), 0, 6);

    $update = "UPDATE `accounts` SET `code`='$code' WHERE `email`='$email'";
    $result = mysqli_query($conn, $update);

    if($result){
        $mailTo = $email;
        $body =
        '
        <p style="text-align: center;"><img src="cid:logo" width="100px"></p>
        Here is your verification code: <h3> '. $code .' </h3>
        ';

        $subject = 'Verification Code - FRS';

        $_SESSION["email"] = $email;

        email($mailTo, $subject, $body);

        $_SESSION["c"] = $code;

        header("Location: ../loginreg/reg-verif.php");
        $_SESSION["sentreg"] = true;
        exit;

    }else{
        header("Location: login.php?error=true");
        exit;
    }
}


if(isset($_GET["em"])){

    $em = $_GET["em"];
    $token = $_GET["token"];
    $mailTo = $em;
    $body =
    "
    <p style='text-align: center;'>
        <img src='cid:logo' width='100px'>
    </p>

    You requested a password reset. <br/>
    Please click the link to reset your password:
    <br/>

    https://www.reservation-mrf.x10.mx/loginreg/reset.php?reset=" . $token."
    ";

    $subject = 'Reset Password - FRS';

    email($mailTo, $subject, $body);

    header("Location: ../loginreg/reset.php?reset=true&token=".$token);
    exit;
}

?>