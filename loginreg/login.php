<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FRS - Reservation Login</title>

    <?php include "../partials/logpartials/logscript.php"; ?>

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

<body>
<div id="divInstallApp">
</div>

<?php
    $_SESSION["loaded"] = false;

    unset($_SESSION["rid"], $_SESSION["rname"], $_SESSION["remail"], $_SESSION["ruser"], $_SESSION["rhashed"], $_SESSION["rtype"], $_SESSION["c"], $_SESSION["temp1"]);

    if(!isset($_SESSION["log"]) && !isset($_SESSION["type"])){
        $_SESSION["sent"] = false;
?>

    <div class="log-container">
        <div class="log-divider" id="register">
    <?php
        include("requests.php");
        require_once '../vendor/autoload.php';

        // init configuration
        $clientID = 'google-client-id-example';
        $clientSecret = 'clientsecret-example';
        $redirectUri = 'https://reservation-mrf.x10.mx/loginreg/login.php';
        // $redirectUri = 'http://localhost:3000/loginreg/login.php';
        
        // create Client Request to access Google API
        $client = new Google_Client();
        $client->setClientId($clientID);
        $client->setClientSecret($clientSecret);
        $client->setRedirectUri($redirectUri);
        $client->addScope("email");
        $client->addScope("profile");

                // authenticate code from Google OAuth Flow
        if (isset($_GET['code'])) {
            $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
            $client->setAccessToken($token['access_token']);
        
            // get profile info
            $google_oauth = new Google_Service_Oauth2($client);
            $google_account_info = $google_oauth->userinfo->get();
            $email =  $google_account_info->email;
            $name =  $google_account_info->name;

            $select = "SELECT * FROM `accounts` WHERE `email`='$email'";

            $selRes = mysqli_query($conn, $select);

            if($selRes){
                if(mysqli_num_rows($selRes) > 0){
                    while($row = mysqli_fetch_assoc($selRes)){
                        $_SESSION["log"] = $row["username"];
                        $_SESSION["email"] = $row["email"];
                        $_SESSION["type"] = $row["type"];

                        $update = "UPDATE `accounts` SET `status` = '1' WHERE `email` = '".$row["email"]."'";
                        $result = mysqli_query($conn, $update);

                        if($result){
                            echo
                            '
                                <script>
                                    $( function(){
                                        location.reload();
                                    });
                                </script>
                            ';
                        }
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
        } else {
    ?>
        </div>

        <div class="logo" id="logo">
            <img src="../assets/logo.png" alt="mrf logo">
        </div>

        <div class="log-divider" id="login">
            <form id="form-log" action="" method="post">
                <p id="form-title"> Sign In</p>
                <p>
                    <input class="log-text" type="text" name="user" id="user" placeholder="Email or Username" required/>
                </p>
                <p>
                    <input class="log-text" type="password" name="pass" id="pass" placeholder="Password" required/>
                    <span id="see" class="hide-pass pass"></span>
                </p>
                <p id="forgot">
                    <a href="reset.php">Forgot Password?</a>
                </p>
                <p>
                    <input type="submit" value="Log In" name="login" id="log-btn"/>
                </p>
                <p style="margin:20px; font-weight: 600; color: gray;">
                    OR
                </p>

                <p>
                    <a href="<?=$client->createAuthUrl()?>"><input type="button" value="Continue with Google" name="google" id="log-g-btn"/></a>
                </p>

                <p id="forgot">
                    No account yet? <a href="register.php?register">Register</a>
                </p> 
            </form>
        </div>
    </div>
</body>

<?php
    }
}else{
    if(($_SESSION["log"] !== "" || $_SESSION["log"] !== NULL) && $_SESSION["type"] === "1"){
        header("Location: ../admin/dashboard.php");
        exit;
    }else if(($_SESSION["log"] !== "" || $_SESSION["log"] !== NULL) && $_SESSION["type"] === "2"){

        if(isset($_SESSION["accept"]) && isset($_SESSION["permid"])){
            if($_SESSION["accept"] === false){
                header("Location: EULA.php?id=" . $_SESSION["permid"]);
                exit;
            }
        }else{
            if(isset($_GET["cancel"])){
                if($_GET["cancel"] === "true"){
            
                    $delete = "DELETE FROM `accounts` WHERE `username`='".$_SESSION["log"]."'";
                    $result = mysqli_query($conn, $delete);
            
                    if($result){
                        echo 
                        '
                        <script>
                            $( function(){
                                $("div.remind").fadeIn(1000);
                                $("div.remind span#message").html("You have to agree to the license agreement to be able to login");
            
                                setTimeout(function(){
                                    window.history.pushState( null, null, "logout.php" );
                                    location.reload();
                                }, 2000);
                            });
                        </script> 
                        ';
                    }
                }
            }else{
                header("Location: ../index.php");
                exit;
            }
        }

    }else{
        header("Location: ../loginreg/login.php?login=false");
        exit;
    }
}

if(isset($_GET["admin"])){
    if($_GET["admin"] === "false"){
        echo 
            '
                <script>
                    $( function(){
                        $("div.remind").delay(1000).fadeIn(1000);
                        $("div.remind span#message").html("Please use a desktop to use administrator access. Thank you.");
    
                        setTimeout( function(){
                            window.history.replaceState( null, null, "login.php" );
                        }, 1500);
                    });
                </script>
            ';
    }
}
?>

</html>