<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FRS - Reservation Register</title>

    <?php 
    include "../partials/logpartials/regscript.php"; 

    $_SESSION["loaded"] = false;
    ?>

    <style>
        #divInstallApp {
            position: absolute;
            padding: .5rem 1rem;
            background-color: rgb(241, 241, 241, .9);
            border: 1px solid #ccc;
            border-radius: 5px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 99999;
            width: 100%;
        }

        #installApp {
            /* margin-right: auto; */
            padding: .4rem 1rem;
            border-radius: 50px;
            border: 1px solid;
            background-color: #1f1f1f;
            color: #f1f1f1;
        }

        #closeInstallPrompt {
            font-size: .9rem;
            color: #333;
            background: none;
            border: none;
            cursor: pointer;
        }

        #ins-text{
            font-size: .8rem;
            color: #1f1f1f;
            padding: 0 1rem;
        }
    </style>
</head>

<?php
if(!isset($_SESSION["ad-log"])){
    $_SESSION["sentreg"] = false;
?>
<body>

<div id="divInstallApp">
</div>

    <?php
        include("requests.php");
        require_once '../vendor/autoload.php';

        // init configuration
        $clientID = 'google-client-id-example';
        $clientSecret = 'clientsecret-example';
        $redirectUri = 'https://reservation-mrf.x10.mx/loginreg/register.php';
        // $redirectUri = 'http://localhost:3000/loginreg/register.php';
        
        // create Client Request to access Google API
        $client = new Google_Client();
        $client->setClientId($clientID);
        $client->setClientSecret($clientSecret);
        $client->setRedirectUri($redirectUri);
        $client->addScope("email");
        $client->addScope("profile");

                // authenticate code from Google OAuth Flow
        if (isset($_GET['code'])) {
            // Fetch the token with the authorization code
            $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
        
            // Check for errors in the token response
            if (isset($token['error'])) {
                header("Location: ../index.php");
                exit;
            }
        
            // Ensure access_token exists in the response before setting it
            if (isset($token['access_token'])) {
                $client->setAccessToken($token['access_token']);
        
                // Get profile info
                $google_oauth = new Google_Service_Oauth2($client);
                $google_account_info = $google_oauth->userinfo->get();
                $email = $google_account_info->email;
                $name = $google_account_info->name;

            $select = "SELECT * FROM `accounts` WHERE `email`='$email'";

            $selRes = mysqli_query($conn, $select);

            if($selRes){
                if(mysqli_num_rows($selRes) > 0){
                    while($row = mysqli_fetch_assoc($selRes)){
                        $_SESSION["log"] = $row["username"];
                        $_SESSION["email"] = $row["email"];
                        $_SESSION["type"] = $row["type"];

                        echo
                            '
                                <script>
                                    $( function(){
                                        location.reload();
                                    });
                                </script>
                            ';
                    }
                }else{

                    function generateRandomUsername($length = 8) {
                        // Characters to use in the username
                        $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
                        $username = '';
                        
                        // Randomly select characters from the list
                        for ($i = 0; $i < $length; $i++) {
                            $username .= $characters[rand(0, strlen($characters) - 1)];
                        }
                        
                        return $username;
                    }

                    function getRandomCharFromRange($start, $end) {
                        return chr(rand($start, $end));
                    }

                    function generateUniqueId($length = 6) {
                        $uniqueId = '';
                        for ($i = 0; $i < $length; $i++) {
                            if (rand(0, 1) === 0) {
                                $uniqueId .= getRandomCharFromRange(48, 57);
                            } else {
                                $uniqueId .= getRandomCharFromRange(65, 90);
                            }
                        }
                        return $uniqueId;
                    }

                    $id = generateUniqueId();
                    $user = generateRandomUsername(8);

                    $insert = "INSERT INTO `accounts` (`id`, `type`, `fullname`, `username`, `email`, `status`) VALUES ('$id', '2', '$name', '$user', '$email', '1')";

                    $insRes = mysqli_query($conn, $insert);

                    if($insRes){

                        $select = "SELECT * FROM `accounts` WHERE `username` = '$user'";

                        $result = mysqli_query($conn, $select);

                        if($result){
                            if(mysqli_num_rows($result) > 0){
                                while($row = mysqli_fetch_assoc($result)){
                                    $_SESSION["log"] = $row["username"];
                                    $_SESSION["email"] = $row["email"];
                                    $_SESSION["type"] = $row["type"];

                                }
                            }

                            $_SESSION["accept"] = false;
                            $_SESSION["permid"] = $id;
                            header("Location: EULA.php?id=" . $id);
                            exit;
                        }
                    }
                }
            }
        }
     } else {
    ?>
    <div class="log-container">
        <div class="log-divider" id="register">
            <form id="form-reg" action="" method="post" autocomplete="off">
                    <p id="form-title"> Register </p>
                    <p>
                        <input class="reg-text" type="text" name="first" id="first" placeholder="First Name" required/>
                    </p>
                    <p>
                        <input class="reg-text" type="text" name="last" id="last" placeholder="Last Name" required/>
                    </p>
                    <p>
                        <input class="reg-text" type="email" name="email" id="email" placeholder="Email" required/>
                    </p>
                    <p>
                        <input class="reg-text" type="text" name="user" id="user" placeholder="Username" pattern=".{6,}" title="Must consist of 6 or more characters"/>
                    </p>
                    <p>
                        <p id="req"> Must have at least 1 number, 1 uppercase, 1 symbol, and at least 8 characters long </p>
                        <p>
                        <input class="reg-text" type="password" name="pass" id="pass" placeholder="Password" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*\W).{8,}" title="Must have at least 1 number, 1 uppercase, 1 symbol, and at least 8 characters long" required/>
                        <span id="see" class="hide-pass pass"></span>
                        </p>
                    </p>
                    <p>
                        <input class="reg-text" type="password" name="cpass" id="cpass" placeholder="Confirm Password" required disabled/>
                        <span id="see" class="hide-cpass cpass"></span>
                    </p>
                    <span id="licens">
                        <input type="checkbox" name="license" id="license" required>
                        <label for="license">I accept the terms in the <a href="EULA.php" target="_blank">license agreement</a></label>
                    </span>
                    
                    <p>
                        <input type="submit" value="Register" name="reg" id="reg-btn" />
                    </p>
                    <p style="margin:2px; font-weight: 600; color: #fcfcfb;">
                        OR
                    </p>

                    <p>
                        <a href="<?=$client->createAuthUrl()?>"><input type="button" value="Continue with Google" name="google" id="reg-g-btn"/></a>
                    </p>

                    <p id="forgot">
                        Already have an account? <a href="login.php?signin">Sign In</a>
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

    if(isset($_SESSION["accept"]) && isset($_SESSION["permid"])){

        if($_SESSION["accept"] === false){
            echo 
                '
                    <script>
                        window.location.href = "../loginreg/EULA.php?id='.$_SESSION["permid"].'";
                    </script>
                ';
        }
    }

    if(isset($_SESSION["temp1"])){
        if($_SESSION["temp1"] !== "" || $_SESSION["temp1"] !== NULL){
            echo 
                '
                    <script>
                        $( function(){
                            $("div.remind").fadeIn(1000);
                            $("div.remind span#message").html("'. $_SESSION["email"] .' has been registered successfully! Redirecting to login page...");

                            setTimeout( function(){
                                window.location.href = "login.php";
                            }, 2000);
                        });
                    </script>
                ';
        }
    }
}else{
    header("Location: ../admin/dashboard.php");
    exit;
}
?>
</body>

</html>