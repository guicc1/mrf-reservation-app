<?php

    if(isset($_POST["reg"])){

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
        $first = $_POST["first"];
        $last = $_POST["last"];
        $name = ucwords(strtolower($last . ", " . $first));
        $email = $_POST["email"];
        $user = $_POST["user"];
        $_SESSION["temp1"] = $_POST["user"];
        $pass = $_POST["pass"];
        $cpass = $_POST["cpass"];
        $hashed = hash("sha256", $cpass);
        $type = 2;

        $regdata = [$id, $name, $email, $user, $hashed, $type];
        list($_SESSION["rid"], $_SESSION["rname"], $_SESSION["remail"], $_SESSION["ruser"], $_SESSION["rhashed"], $_SESSION["rtype"]) = $regdata;

        $selUser = "SELECT `username` FROM `accounts` WHERE `username` = '$user'";
        $selEmail = "SELECT `email` FROM `accounts` WHERE `email` = '$email'";

        $resUser = mysqli_query($conn, $selUser);
        $resEmail = mysqli_query($conn, $selEmail);

        if(mysqli_num_rows($resUser) > 0){

            echo 
            '
                <script>
                    $( function(){
                        $("div.remind").fadeIn(1000);
                        $("div.remind span#message").html("Username already exists. Try another one.");
                    });
                </script> 
            ';

        }else if(mysqli_num_rows($resEmail) > 0){

            echo 
            '
                <script>
                    $( function(){
                        $("div.remind").fadeIn(1000);
                        $("div.remind span#message").html("Email is associated with an account already");
                    });
                </script>
            ';

        }else if($pass !== $cpass){
            echo 
            '
                <script>
                    $( function(){
                        $()
                        $("div.remind").fadeIn(1000);
                        $("div.remind span#message").html("Email is associated with an account already");
                    });
                </script>
            ';
        }else{

            header("Location: ../emailer/emails.php?regverif=". $email ."");
            exit;

           
        }
    }

    if(isset($_POST["verify"])){

        $code = $_POST["code1"] . $_POST["code2"] . $_POST["code3"] . $_POST["code4"] . $_POST["code5"] . $_POST["code6"];

        $id = $_SESSION["rid"];
        $name = $_SESSION["rname"];
        $email = $_SESSION["remail"];
        $user = $_SESSION["ruser"];
        $hashed = $_SESSION["rhashed"];
        $type = $_SESSION["rtype"];
        $c = $_SESSION["c"];

        $_SESSION["temp1"] = $user;

        if($code === $c){
            $add = "INSERT INTO `accounts`(`id`, `type`,`fullname`, `username`, `password`, `email`, `contact`, `status`) VALUES ('$id','$type','$name','$user','$hashed','$email','', '2')";
            $result = mysqli_query($conn, $add);

            if($result){
                echo 
                '
                    <script>
                        $( function(){
                            window.location.href = "register.php";
                        });
                    </script>
                ';
            }
        }else{
            echo 
            '
                <script>
                    $( function(){
                        $("div.remind").delay(1000).fadeIn(1000);
                        $("div.remind span#message").html("Incorrect verification code entered. Please try again or resend another code.");
                    });
                </script>
            ';
        }
    }

    if(isset($_POST["login"])){

        $sUser = "superadmin";
        $sPass = "samplepassword";

        $user = $_POST["user"];
        $pass = $_POST["pass"];
        $hash = hash("sha256", $pass);
        $_SESSION["temp"] = $_POST["user"];

        if($user === $sUser && $sPass === $pass){
            $_SESSION["log"] = $sUser;
            $_SESSION["type"] = "1";
            header("Location: ../admin/dashboard.php"); 
            exit;
        }else{

            $select = "SELECT * FROM `accounts` WHERE `username`='$user' OR `email`='$user'";
            $result = mysqli_query($conn, $select);

            if(mysqli_num_rows($result) > 0){

                $row = mysqli_fetch_assoc($result);

                $email = $row["email"];

                if($hash !== $row["password"]){
                    echo 
                    '
                        <script>
                            $( function(){
                                $("div.remind").fadeIn(1000);
                                $("div.remind span#message").html("Incorrect Password, try again please.");
                            });
                        </script>
                    ';
                    
                }else{

                    if($row["status"] === "3"){
                        echo 
                            '
                                <script>
                                    $( function(){
                                        $("div.remind").fadeIn(1000);
                                        $("div.remind span#message").html("This account is currently locked. Must reset your password or contact administrator.");
                                    });
                                </script>
                            ';
                    }else if($row["status"] === "4"){
                        echo 
                            '
                                <script>
                                    $( function(){
                                        $("div.remind").fadeIn(1000);
                                        $("div.remind span#message").html("This account is currently disabled. Please contact your administrator.");
                                    });
                                </script>
                            ';
                    }else if($row["status"] == "1"){
                        echo 
                        '
                            <script>
                                $( function(){
                                    $("div.remind").fadeIn(1000);
                                    $("div.remind span#message").html("Logout from other device first then re-login to this device.");
                                });
                            </script>
                        ';
                    }else if($row["status"] == "2" || $row["status"] == "5"){
                        if(!isset($_COOKIE["token"])){
                            header("Location: ../emailer/emails.php?sendverif=". $email ."");
                            exit;
                        }else{
                            $user = $_SESSION["temp"];

                            function token(){

                                $usertok = null;
                        
                                if(isset($_SESSION["temp"])){
                                    $usertok = hash("sha256", $_SESSION["temp"]);
                                }
                                
                                return $usertok;
                            }
            
                            $_SESSION["token"] = token();

                            if($_COOKIE["token"] === $_SESSION["token"]){

                                $select = "SELECT * FROM `accounts` WHERE `username`='$user' OR `email`='$user'";

                                $result = mysqli_query($conn, $select);
    
                                if(mysqli_num_rows($result) > 0){
    
                                    $row = mysqli_fetch_assoc($result);
    
                                    $id = $row["id"];

                                    $_SESSION["email"] = $row["email"];
                                    
                                    if($row["type"] == "1" && $row["status"] == "2"){
    
                                        $update = "UPDATE `accounts` SET `status`='1' WHERE `id`='$id'";
                                        $result = mysqli_query($conn, $update);
                    
                                        if($result){
                                            $_SESSION["log"] = $row["username"];
                                            $_SESSION["type"] = $row["type"];
                    
                                            unset($_SESSION["temp"]);
                                            unset($_SESSION["code"]);
                    
                                            header("Location: ../admin/dashboard.php");
                                            exit;
                                        }
                    
                                    }else if($row["type"] == "2" && $row["status"] == "2"){
                    
                                        $update = "UPDATE `accounts` SET `status`='1' WHERE `id`='$id'";
                                        $result = mysqli_query($conn, $update);
                                        
                                        if($result){
                                            $_SESSION["log"] = $row["username"];
                                            $_SESSION["type"] = $row["type"];
                    
                                            unset($_SESSION["temp"]);
                                            unset($_SESSION["code"]);
                    
                                            header("Location: ../index.php");
                                            exit;
                    
                                        }
                    
                                    }else{
                                        echo 
                                        '
                                            <script>
                                                $( function(){
                                                    $("div.remind").fadeIn(1000);
                                                    $("div.remind span#message").html("We\'re having some trouble right now, please standby.");
                                                    setTimeout( function(){
                                                        location.href = "index.php?error";
                                                    }, 1500);
                                                });
                                            </script>
                                        ';
                                    }
                                }
                            }else{
                                header("Location: ../emailer/emails.php?sendverif=". $email ."");
                                exit;
                            }
                        }

                    }else{
                        echo 
                        '
                            <script>
                                $( function(){
                                    $("div.remind").fadeIn(1000);
                                    $("div.remind span#message").html("We\'re having some trouble right now, please standby.");
                                });
                            </script>
                        ';
                    }

                }
            }else{
                echo 
                '
                    <script>
                        $( function(){
                            $()
                            $("div.remind").fadeIn(1000);
                            $("div.remind span#message").html("Username or email entered doesn\'t exist. Try to register first.");
                        });
                    </script>
                ';

            }
        }
    }

    if(isset($_POST["otp"])){

        $code = $_POST["code1"] . $_POST["code2"] . $_POST["code3"] . $_POST["code4"];

        $user = $_SESSION["temp"];

        $select = "SELECT * FROM `accounts` WHERE `username`='$user' OR `email`='$user'";
        $result = mysqli_query($conn, $select);

        if(mysqli_num_rows($result) > 0){

            $row = mysqli_fetch_assoc($result);

            $id = $row["id"];

            if($row["code"] == $code){

                if($row["type"] == "1" && $row["status"] == "2"){

                    $update = "UPDATE `accounts` SET `status`='1' WHERE `id`='$id'";
                    $result = mysqli_query($conn, $update);

                    if($result){
                        $_SESSION["log"] = $row["username"];
                        $_SESSION["type"] = $row["type"];

                        unset($_SESSION["temp"]);
                        unset($_SESSION["code"]);

                        function token(){
                            $usertok = null;
                    
                            if(isset($_SESSION["log"])){
                                $usertok = hash("sha256", $_SESSION["log"]);
                            }
                            
                            return $usertok;
                        }
        
                        $_SESSION["token"] = token();

                        header("Location: ../admin/dashboard.php");
                        exit;
                    }

                }else if($row["type"] == "2" && $row["status"] == "2"){

                    $update = "UPDATE `accounts` SET `status`='1' WHERE `id`='$id'";
                    $result = mysqli_query($conn, $update);
                    
                    if($result){
                        $_SESSION["log"] = $row["username"];
                        $_SESSION["type"] = $row["type"];

                        unset($_SESSION["temp"]);
                        unset($_SESSION["code"]);

                        function token(){
                            $usertok = null;
                    
                            if(isset($_SESSION["log"])){
                                $usertok = hash("sha256", $_SESSION["log"]);
                            }
                            
                            return $usertok;
                        }
        
                        $_SESSION["token"] = token();

                        header("Location: ../index.php");
                        exit;

                    }

                }else{
                    echo 
                    '
                        <script>
                            $( function(){
                                $("div.remind").fadeIn(1000);
                                $("div.remind span#message").html("We\'re having some trouble right now, please standby.");
                            });
                        </script>
                    ';
                }
            }else{
                echo 
                '
                    <script>
                        $( function(){
                            $("div.remind").delay(1000).fadeIn(1000);
                            $("div.remind span#message").html("Incorrect verification code entered. Please try again or resend another code.");
                        });
                    </script>
                ';
            }
        }
    }

    if(isset($_GET["disabled"])){
        if($_GET["disabled"] == "true"){
            echo 
                '
                <script>
                    $( function(){
                        $()
                        $("div.remind").fadeIn(1000);
                        $("div.remind span#message").html("Your account might be disabled for some reason. Please contact your administrator.");
                    });
                </script>
                ';
        }
    }

    if(isset($_GET["deleted"])){
        if($_GET["deleted"] == "true"){
            echo 
                '
                <script>
                    $( function(){
                        $()
                        $("div.remind").fadeIn(1000);
                        $("div.remind span#message").html("We\'ve encountered some errors. Please contact your administrator.");
                    });
                </script>
                ';
        }
    }

    if(isset($_GET["error"])){
        if($_GET["error"] == "true"){
            echo 
                '
                <script>
                    $( function(){
                        $()
                        $("div.remind").fadeIn(1000);
                        $("div.remind span#message").html("We\'ve encountered some errors. Please contact your administrator immediately.");
                    });
                </script>
                ';
        }
    }

    if(isset($_GET["login"])){
        if($_GET["login"] == "false"){
            echo 
                '
                <script>
                    $( function(){
                        $()
                        $("div.remind").fadeIn(1000);
                        $("div.remind span#message").html("You need to login first.");
                    });
                </script>
                ';
        }else if($_GET["login"] == "failed"){
            echo 
                '
                <script>
                    $( function(){
                        $()
                        $("div.remind").fadeIn(1000);
                        $("div.remind span#message").html("Enter your credentials first.");
                    });
                </script>
                ';
        }
    }

    if(isset($_GET["email"])){
        if($_GET["email"] == "notexist"){
            echo 
                '
                <script>
                    $( function(){
                        $()
                        $("div.remind").fadeIn(1000);
                        $("div.remind span#message").html("Email of this account do not exist.");
                    });
                </script>
                ';
        }
    }

    if(isset($_POST["confirm"])){
        
        if(isset($_POST["email-user"])){

            $user = $_POST["email-user"];


        }
    }
?>