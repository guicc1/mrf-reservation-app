<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FRS - Verification</title>

    <?php include "../partials/logpartials/reset.php"; ?>

</head>

<body>

    <div class="reset-cont">
        <div class="reset-form">
            <span id="logo">
                <img src="../assets/logo.png" alt="MRF Logo">
            </span>
            <p id="title">
                    Reset Password
            </p>
            <form action="" method="post">

                <div class="prereset">
                    <p id="reminder">
                        Enter your email or username:
                    </p>
                    <p>
                        <input type="text" name="email-user" id="email-user" placeholder="Username or Email">
                    </p>
                    <p id="confirm">
                        <input type="submit" id="confirm" name="confirm" value="Confirm">
                    </p>
                </div>
            </form>

            <form action="" method="post">
                <div class="reset">
                    <p id="pass-rem">
                        Must have at least 1 number, 1 uppercase, 1 symbol, and at least 8 characters long 
                    </p>
                    <p>
                        <input type="password" name="newpass" id="newpass" placeholder="Enter new password" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*\W).{8,}" title="Must have at least 1 number, 1 uppercase, 1 symbol, and at least 8 characters long" required>
                    </p>
                    <p>
                        <input type="password" name="newcpass" id="newcpass" placeholder="Confirm new password" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*\W).{8,}" title="Must have at least 1 number, 1 uppercase, 1 symbol, and at least 8 characters long" required>
                    </p>
                    <p>
                        <span id="show"> Show Password </span>
                    </p>
                    <p id="confirm">
                        <input type="submit" id="confirm" name="passres" value="Confirm">
                    </p>
                </div>
            </form>
        </div>
    </div>
        
</body>

</html>

<?php 

    if(isset($_POST["confirm"])){
        if(isset($_POST["email-user"])){
            if($_POST["email-user"] === "" || $_POST["email-user"] === NULL){
                echo 
                    '
                        <script>
                            $( function(){
                                $("div.remind").fadeIn(1000);
                                $("div.remind span#message").html("Username or email doesn\'t exist. Try another one.");
                            });
                        </script> 
                    ';
            }else{
                $user = $_POST["email-user"];
                $select = "SELECT * FROM `accounts` WHERE `username`='$user' OR `email` = '$user'";
                $result = mysqli_query($conn, $select);

                $token = bin2hex(random_bytes(16));
        
                if(mysqli_num_rows($result) > 0){

                    $row = mysqli_fetch_assoc($result);
                    $em = $row["email"];

                    $update = "UPDATE `accounts` SET `token` = '$token' WHERE `username` = '$user' OR `email` = '$user'";
                    $result = mysqli_query($conn, $update);

                    if($result){
                        header("Location: ../emailer/emails.php?em=".$em."&token=". $token);
                        exit;
                    }

                }else{
                    echo 
                        '
                            <script>
                                $( function(){
                                    $("div.remind").fadeIn(1000);
                                    $("div.remind span#message").html("Username or email entered doesn\'t exist. Please try another one.");
                                });
                            </script> 
                        ';
                }
            }
        }
    }

    if(isset($_GET["reset"])){

        if($_GET["reset"] === "true" && isset($_GET["token"])){
            
            echo 
            '
                <script>
                    $( function(){
                        $("div.remind").fadeIn(1000);
                        $("div.remind span#message").html("We sent you a reset link. Please check your email.");
                    });
                </script> 

                <style>
                    div.reset-cont{
                        display: none;
                    }
                </style>

                <p style="text-align: center"> <a href="login.php"> Go back to login page </a></p>
            ';
        }else{

            $token = $_GET["reset"];

            $select = "SELECT * FROM `accounts` WHERE `token` = '$token'";
            $result = mysqli_query($conn, $select);

            if(mysqli_num_rows($result) > 0){
                echo 
                    "
                    <style>
                        div.prereset{
                            display: none;
                        }
                        
                        div.reset{
                            display: block;
                        }
                    </style>
                    ";

                $row = mysqli_fetch_assoc($result);
                
                $user = $row["username"];
                $_SESSION["user"] = $user;

            }else{
                echo 
                '
                <style>
                    div.reset-cont{
                        display: none;
                    }
                </style>

                <script>
                    $( function(){
                        $("div.remind").fadeIn(1000);
                        $("div.remind span#message").html("This link\'s token is not existing. Please try again.");
                    });
                </script>

                <p style="text-align: center"> <a href="login.php"> Go back to login page </a></p>
                ';
            }
        }
    }

    if(isset($_POST["passres"])){

        $user = $_SESSION["user"];
        $new = $_POST["newpass"];
        $newc = $_POST["newcpass"];

        if($new === $newc){
            $hashed = hash("sha256", $newc);

            $update = "UPDATE `accounts` SET `password` = '$hashed' WHERE `username` = '$user'";
            $result = mysqli_query($conn, $update);
    
            if($result){
                echo 
                '
                    <script>
                        $( function(){
                            $("div.remind").fadeIn(1000);
                            $("div.remind span#message").html("Password has been reset for '.$user.'. Redirecting you to login page...");

                            setTimeout( function(){
                                window.location.href = "../loginreg/login.php";
                            }, 3000);
                        });

                    </script>
                ';

                $update = "UPDATE `accounts` SET `token` = NULL WHERE `username` = '$user'";
                $result = mysqli_query($conn, $update);

                unset($_SESSION["user"]);
            }

        }else{
            echo 
            '
                <script>
                    $( function(){
                        $("div.remind").fadeIn(1000);
                        $("div.remind span#message").html("Your password doesn\'t match. Please double check your input.");
                    });
                </script>
            ';
        }        
    }

?>