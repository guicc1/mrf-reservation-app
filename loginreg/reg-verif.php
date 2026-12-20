<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FRS - Verification</title>

    <?php include "../partials/logpartials/regverif.php"; ?>

</head>

<body>

<?php
include('requests.php');

if($_SESSION["sentreg"] === false){
    session_unset();
    session_destroy();
    header("Location: ../loginreg/login.php?login=failed");
    exit;
}elseif($_SESSION["sentreg"] === NULL || $_SESSION["sentreg"] === ""){
    session_unset();
    session_destroy();
    header("Location: ../loginreg/login.php?login=failed");
    exit;
}else{
    
    if(isset($_SESSION["temp1"])){

        if($_SESSION["temp1"] == "" || $_SESSION["temp1"] == NULL){
            header("Location: ../loginreg/login.php?login=false");
            exit;
        }else{

            function mask_email($email) {

                list($local, $domain) = explode('@', $email);
            
                $local_length = strlen($local);
                
                if ($local_length <= 2) {
                    return $email;
                }
            
                $first = $local[0];
                $last = $local[$local_length - 1];
            
                $masked_local = $first . str_repeat('*', $local_length - 2) . $last;
            
                return $masked_local . '@' . $domain;
            }

            $email = mask_email($_SESSION["email"]);

?>

    <div class="log-container">
        <div class="log-divider" id="register">
            <form id="form-verif" action="" method="post">
                    <p id="form-title"> Account Verification </p>
                    <p id="remind">
                        We sent a 6-digit verification code to your email at <b><?php echo $email; ?></b>
                    </p>
                    <p id="caption">
                            Please enter the code here:
                        </p>
                    <div class="inputs">

                        <input id="verif-text" type="number" name="code1" max="9">
                        <input id="verif-text" type="number" name="code2" max="9" disabled>
                        <input id="verif-text" type="number" name="code3" max="9" disabled>
                        <input id="verif-text" type="number" name="code4" max="9" disabled>
                        <input id="verif-text" type="number" name="code5" max="9" disabled>
                        <input id="verif-text" type="number" name="code6" max="9" disabled>
                    </div>
                    <p id="resend">
                        Didn't received any code? <a href="../emailer/emails.php?resend1">Resend <span id="countdown" style="display:none;"></span></a>
                    </p>
                    <p>
                        <input type="submit" value="Verify" name="verify" id="reg-btn"/>
                    </p>
 
            </form>
        </div>

        <div class="logo" id="logo">
            <img src="../assets/logo.png" alt="mrf logo">
        </div>

        <div class="log-divider" id="login">

        </div>
    </div>
<?php
        }
    }else{
        header("Location: ../loginreg/login.php?login=false");
        exit;
    }
}
?>
</body>

</html>