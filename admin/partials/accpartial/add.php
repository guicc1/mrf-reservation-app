<?php

include_once("../emailer/emails.php");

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

    if(isset($_POST["save"])){

        if($_POST["acc-id"] === "" || $_POST["acc-id"] === NULL){

            $id = generateUniqueId();
            $name = ucwords(strtolower($_POST["name"]));
            $user = $_POST["username"];
            $pass = $_POST["password"];
            $hashed = hash("sha256", $pass);
            $email = $_POST["email"];
            $contact = $_POST["contact"];
            $type = $_POST["pos"];

            if($type === NULL || $type === ""){
                $type = 1;
            }else{
                $type = $_POST["pos"];
            }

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
            }else{
                $add = "INSERT INTO `accounts`(`id`, `type`,`fullname`, `username`, `password`, `email`, `contact`, `status`) VALUES ('$id','$type','$name','$user','$hashed','$email','$contact', '2')";
                $result = mysqli_query($conn, $add);
        
                if($result){
                    echo 
                    '
                        <script>
                            $( function(){
                                $("div.remind").fadeIn(1000);
                                $("div.remind span#message").html("Account for email '. $email .' has been created successfully!");
                            });
                        </script>
                    ';

                    $mailTo = $email;
                    $body =
                    '
                    <p style="text-align: center;"><img src="cid:logo" width="100px"></p>

                    <p style="text-align: center;">
                        Welcome! You can now reserve your own schedule anytime you want in just few clicks! <br/><br/>
                        Just log into our website <a href="https://www.reservation-mrf.x10.mx/"> www.reservation-mrf.x10.mx </a> <br>
                        using your credentials provided below:
                        <br><br>
                        Username: <b>'.$user.'</b> <br>
                        Password: <b>'.$pass.'</b>
                        <br>
                        <br>
                        <br>
                        You can also login using your email: '.$email.'
                        <br>
                        Looking forward to accommodate you soon!
                        <br>
                        <br>
                        <i style="font-size: 10px">Please do not share your credentials to others.</i>
                    </p>
                    ';

                    $subject = 'Your account has been created!';

                    email($mailTo, $subject, $body);
                }
            }
            
        }else{

            $id = $_POST["acc-id"];
            $name = ucwords(strtolower($_POST["name"]));
            $user = $_POST["username"];
            $pass = $_POST["password"];
            $hashed = hash("sha256", $pass);
            $email = $_POST["email"];
            $contact = $_POST["contact"];
            $type = $_POST["pos"];

            $select = "SELECT * FROM `accounts` where `id` = '$id'";
            $result = mysqli_query($conn, $select);
            $row = mysqli_fetch_assoc($result);

            if($row['password'] !== $pass){

                $update = "UPDATE `accounts` SET `type`='$type',`fullname`='$name',`username`='$user',`password`='$hashed',`email`='$email',`contact`='$contact',`status`='2' WHERE `id` = '$id'";

                $resUpdate = mysqli_query($conn, $update);

                if($resUpdate){
                    echo 
                        '
                            <script>
                                $( function(){
                                    $("div.remind").fadeIn(1000);
                                    $("div.remind span#message").html("Password is updated for account: '. $user .'. User will be notified via email.");
                                });
                            </script>
                        ';

                    $mailTo = $email;
                    $body =
                    '
                    <p style="text-align: center;"><img src="cid:logo" width="100px"></p>

                    <p style="text-align: center;">
                        You received this email because your password has been updated.
                        <br/><br/>
                        Here is your new password:<br>
                        <br><br>
                        <b>'.$pass.'</b>
                        <br>
                        <br>
                        <br>
                        Login now with your new password using your registered email: '.$email.'
                        <br> - OR -
                        <br>
                        your username: '.$user.'
                        <br>
                        <br>
                        <i style="font-size: 10px">Please do not share your credentials to others.</i>
                    </p>
                    ';

                    $subject = 'Your password has been updated!';

                    email($mailTo, $subject, $body);
                }
            }else if($row['username'] !== $user){

                $update = "UPDATE `accounts` SET `type`='$type',`fullname`='$name',`username`='$user',`password`='$hashed',`email`='$email',`contact`='$contact' WHERE `id` = '$id'";

                $result = mysqli_query($conn, $update);

                if($result){

                    echo 
                        '
                            <script>
                                $( function(){
                                    $("div.remind").fadeIn(1000);
                                    $("div.remind span#message").html("Username has been changed from '. $row["username"] . ' to '. $user .'. User will be notified via email.");
                                });
                            </script>
                        ';

                    $mailTo = $email;
                    $body =
                    '
                    <p style="text-align: center;"><img src="cid:logo" width="100px"></p>

                    <p style="text-align: center;">
                        You received this email because your username has been updated.
                        <br/><br/>
                        Here is your new username:<br>
                        <br><br>
                        <b>'.$user.'</b>
                        <br>
                        <br>
                        <br>
                        Login now with your new username or using your registered email: '.$email.'
                        <br>
                        <br>
                        <i style="font-size: 10px">Please do not share your credentials to others.</i>
                    </p>
                    ';

                    $subject = 'Your username has been updated!';

                    email($mailTo, $subject, $body);
                }
            }else{

                $update = "UPDATE `accounts` SET `type`='$type',`fullname`='$name',`username`='$user',`password`='$pass',`email`='$email',`contact`='$contact',`status`='2' WHERE `id` = '$id'";
                $resUpdate = mysqli_query($conn, $update);

                if($resUpdate){
                    echo 
                        '
                            <script>
                                $( function(){
                                    $("div.remind").fadeIn(1000);
                                    $("div.remind span#message").html("Information updated successfully!");
                                });
                            </script>
                        ';

                    $mailTo = $email;
                    $body =
                    '
                    <p style="text-align: center;"><img src="cid:logo" width="100px"></p>

                    <p style="text-align: center;">
                        You received this email because your account information has been updated.
                        <br/><br/>
                        <br>
                        Login now to check your updated information 
                        <br>
                        using your registered email: '.$email.'
                        <br>
                        - OR -
                        <br>
                        your username: '.$user.'
                        <br>
                        <br>
                        <i style="font-size: 10px">Please do not share your credentials to others.</i>
                    </p>
                    ';

                    $subject = 'Your account information has been updated!';

                    email($mailTo, $subject, $body);
                }
            }
        }
    }

    if(isset($_POST["click"])){
        if($_POST["click"] == "1"){
            $id = $_POST["acc-id"];
            $email = $_POST["email"];

            $update = "UPDATE `accounts` SET `status` = '4' WHERE `id` = '$id'";
            $result = mysqli_query($conn, $update);

            if(mysqli_affected_rows($conn) > 0){
                echo 
                    '
                        <script>
                            $( function(){
                                $("div.remind").fadeIn(1000);
                                $("div.remind span#message").html("Account '. $email .' has been disabled. User is notified via email.");
                            });
                        </script>
                    ';

                $mailTo = $email;
                $body =
                '
                <p style="text-align: center;"><img src="cid:logo" width="100px"></p>

                <p style="text-align: center;">
                    We want to let you know that your account has been <b> disabled </b> due to some reasons.
                    <br/>
                    <br/>
                    If you think this is due to some error or mistake,
                    <br/>
                    please contact our administrator to re-enable your account.
                    <br>
                    Thank you!
                </p>
                ';

                $subject = 'Your account has been disabled.';

                email($mailTo, $subject, $body);
            }
        }else if($_POST["click"] == "2"){
            $id = $_POST["acc-id"];
            $email = $_POST["email"];

            $update = "UPDATE `accounts` SET `status` = '2' WHERE `id` = '$id'";
            $result = mysqli_query($conn, $update);

            if(mysqli_affected_rows($conn) > 0){
                echo 
                    '
                        <script>
                            $( function(){
                                $("div.remind").fadeIn(1000);
                                $("div.remind span#message").html("Account '. $email .' has been re-enabled. User is notified via email.");
                            });
                        </script>
                    ';

                $mailTo = $email;
                $body =
                '
                <p style="text-align: center;"><img src="cid:logo" width="100px"></p>

                <p style="text-align: center;">
                    We want to let you know that your account has been <b> re-enabled </b> by our administrator!
                    <br/>
                    <br/>
                    You can now make reservations through our website <a href="https://www.reservation-mrf.x10.mx/">www.reservation-mrf.x10.mx</a>
                    <br/>
                    Login now with your registered email: '.$email.'
                    <br>
                    Thank you!
                </p>
                ';

                $subject = 'Your account has been re-enabled.';

                email($mailTo, $subject, $body);
            }
        }else{
            $id = $_POST["acc-id"];
            $email = $_POST["email"];

            $select = "SELECT * FROM `accounts` WHERE `id` = '$id'";
            $result = mysqli_query($conn, $select);

            if(mysqli_num_rows($result) > 0){

                $row = mysqli_fetch_assoc($result);

                if($row["status"] === "4"){

                    $delete = "DELETE FROM `accounts` WHERE `id` = '$id'";
                    $resDel = mysqli_query($conn, $delete);

                    if($resDel){

                        $cur_user = $row["username"];

                        $delAll = "DELETE FROM `bball_res` WHERE `email` = '$email';
                        DELETE FROM `feedback` WHERE `email` = '$email';
                        DELETE FROM `gym_res` WHERE `email` = '$email';
                        DELETE FROM `help` WHERE `from` = '$cur_user' OR `to` = '$cur_user';
                        ";

                        $resDel = mysqli_multi_query($conn, $delAll);

                        if($resDel){
                            do {
                                // Store result if there are any
                                if ($result = mysqli_store_result($conn)) {
                                    mysqli_free_result($result); // Free the result
                                }
                            } while (mysqli_next_result($conn));
                        }

                        echo 
                        '
                            <script>
                                $( function(){
                                    $("div.remind").fadeIn(1000);
                                    $("div.remind span#message").html("A disabled account '. $email .' has now deleted. User will be notified via email.");
                                });
                            </script>
                        ';

                        $mailTo = $email;
                        $body =
                        '
                        <p style="text-align: center;"><img src="cid:logo" width="100px"></p>

                        <p style="text-align: center;">
                            We want to let you know that your account has been deleted on our system.
                            <br/>
                            If you think this is due to some error or mistake, please contact our administrator immediately.
                            <br/>
                            Thank you!
                        </p>
                        ';

                        $subject = 'We\'re sorry to see you go.';

                        email($mailTo, $subject, $body);
                    }
                }else{
                    echo 
                        '
                            <script>
                                $( function(){
                                    $("div.remind").fadeIn(1000);
                                    $("div.remind span#message").html("The account '. $email .' must be on disabled status first before deleting it.");
                                });
                            </script>
                        ';
                }
            }
        }
    }
?>