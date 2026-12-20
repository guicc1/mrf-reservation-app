<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FRS - Profile</title>
    
    <?php 
        include "./partials/header.php";
    ?>

</head>

<body loading="lazy">

    <div class="title">
        <h6 id="title">Facility Reservation System - Anonymized Demo</h6>
    </div>

    <?php 
        function deleteChat($conn){

            $curr_user = $_SESSION["log"];
            $delete = "DELETE FROM `help` WHERE `from` = '$curr_user' OR `to` = '$curr_user'";
            mysqli_query($conn, $delete);
        }


        if(isset($_SESSION["log"]) && isset($_SESSION["type"])){

            if($_SESSION["log"] == "" || $_SESSION["log"] == NULL){
                header("Location: loginreg/login.php?login=false");
                exit;
            }else if(($_SESSION["log"] !== "" || $_SESSION["log"] !== NULL) && $_SESSION["type"] === "2"){
                
        include "./partials/nav.php";

        $_SESSION["loaded"] = true;

        ?>
            <script>
                $(function() {
                    $("li.guest").css({"display" : "none"});
                });
            </script>
        
        <?php

        $user = $_SESSION["log"];

        // echo $user;

        $select = "SELECT * FROM `accounts` WHERE `email` = '$user' OR `username` = '$user'";

        $result = mysqli_query($conn, $select);

        if($result){
            $row = mysqli_fetch_assoc($result);

            $parts = explode(',', $row["fullname"]);

            if (count($parts) == 2) {
                $lastName = trim($parts[0]);
                $firstMiddle = trim($parts[1]); 

                $name = $firstMiddle . ' ' . $lastName;
            } else {
                $name = $row["fullname"];
            }

            $id = $row["id"];
            $email = $row["email"];
            $contact = $row["contact"];
            $username = $row["username"];
            $password = $row["password"];
        }
    ?>
<form id="prof-frm" method="post">
    <div class="profile" id="profile">
        <div class="profile-cont">
            <div class="top">
                <div class="head">
                    <span> Personal Information </span>
                </div>
                <div class="profile-info">
                    <p><span> Name: </span> 
                    <input type="text" name="name" placeholder="Juan Dela Cruz" value="<?=$name?>" required readonly> </p>
                    <p><span> Email: </span> <input type="email" name="email" placeholder="abcd@gmail.com" value="<?=$email?>" required readonly> </p>
                    <p><span> Contact #: </span> <input type="text" name="contact" placeholder="09123456789" onkeypress="return (event.charCode !=8 && event.charCode == 0 || (event.charCode >= 48 && event.charCode <= 57))" value="<?=$contact?>" required readonly> </p>
                </div>

                <div class="edit-btn">
                    <span>Edit</span>
                </div>
            </div>
</form>
<form id="prof-frm1" method="post">

            <div class="bottom">
                <div class="account">
                    <div> Account Information </div>
                    <p><span>Username: </span> <input type="text" name="user" id="user" placeholder="user123" value="<?=$username;?>" required readonly> </p>
                    <p><span>Password: </span>
                    <input type="password" name="pass" id="pass" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*\W).{8,}" title="Must have at least 1 number, 1 uppercase, 1 symbol, and at least 8 characters long" value="<?=$password?>" required readonly> </p>
                </div>

                <div class="update-btn">
                    <span>Update</span>
                </div>
            </div>
        </div>
    </div>
</form>
<?php

    if(isset($_POST["name"])){

        $newName = $_POST["name"];
        $newEmail = $_POST["email"];
        $newContact = $_POST["contact"];

        $nameParts = explode(' ', trim($_POST["name"]));

        if (count($nameParts) >= 2) {

            $lastName = array_pop($nameParts);
            
            $firstAndMiddleNames = implode(' ', $nameParts);
            
            $newName = "$lastName, $firstAndMiddleNames";
            
        } else {
            $newName = $_POST["name"];
        }

        $update = "UPDATE `accounts` SET `fullname`='$newName', `email`='$newEmail', `contact`='$newContact' WHERE `id`='$id'";

        $result = mysqli_query($conn, $update);

        if($result){
            echo 
                '
                    <script>
                        $( function(){
                            $("div.remind").fadeIn(1000);
                            $("div.remind span#message").html("You have successfully updated your information.");
                        });
                    </script> 
                ';
        }else{
            echo 
                '
                    <script>
                        $( function(){
                            $("div.remind").fadeIn(1000);
                            $("div.remind span#message").html("Something went wrong. Please contact administrator.");
                        });
                    </script> 
                ';
        }

        echo 
        '
            <script>
                $( function(){
                    setTimeout( function(){
                        location.reload()
                    }, 1500);
                });
            </script> 
        ';
    }else if(isset($_POST["user"])){

        $newUser = $_POST["user"];
        $newPass = $_POST["pass"];

        $select = "SELECT `username`, `password` FROM `accounts` WHERE `id`='$id'";

        $result = mysqli_query($conn, $select);

            if($result){
                if(mysqli_num_rows($result) > 0){
                    while($row = mysqli_fetch_assoc($result)){
                        $currUser = $row["username"];
                        $currPass = $row["password"];
                    }

                    $hashed = hash("sha256", $newPass);

                    if($hashed !== $currPass){
                        $update = "UPDATE `accounts` SET `password`='$hashed', `status`='2' WHERE `id`='$id'";

                        $result = mysqli_query($conn, $update);

                        if($result){
                            echo 
                                '
                                    <script>
                                        $( function(){
                                            $("div.remind").fadeIn(1000);
                                            $("div.remind span#message").html("You have successfully updated your credentials.");
                                        });
                                    </script> 
                                ';
                        }else{
                            echo 
                                '
                                    <script>
                                        $( function(){
                                            $("div.remind").fadeIn(1000);
                                            $("div.remind span#message").html("Something went wrong. Please contact administrator.");
                                        });
                                    </script> 
                                ';
                        }

                    }else if($newUser !== $currUser){
                        $update = "UPDATE `accounts` SET `username`='$newUser', `status`='2' WHERE `id`='$id'";

                        $result = mysqli_query($conn, $update);

                        if($result){
                            echo 
                                '
                                    <script>
                                        $( function(){
                                            $("div.remind").fadeIn(1000);
                                            $("div.remind span#message").html("You have successfully updated your credentials.");
                                        });
                                    </script> 
                                ';
                        }else{
                            echo 
                                '
                                    <script>
                                        $( function(){
                                            $("div.remind").fadeIn(1000);
                                            $("div.remind span#message").html("Something went wrong. Please contact administrator.");
                                        });
                                    </script> 
                                ';
                        }
                    }else{
                        $update = "UPDATE `accounts` SET `password`='$currPass', `username`='$currUser' WHERE `id`='$id'";

                        $result = mysqli_query($conn, $update);

                        if($result){
                            echo 
                                '
                                    <script>
                                        $( function(){
                                            $("div.remind").fadeIn(1000);
                                            $("div.remind span#message").html("You have successfully updated your credentials.");
                                        });
                                    </script> 
                                ';
                        }else{
                            echo 
                                '
                                    <script>
                                        $( function(){
                                            $("div.remind").fadeIn(1000);
                                            $("div.remind span#message").html("Something went wrong. Please contact administrator.");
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
                                $("div.remind").fadeIn(1000);
                                $("div.remind span#message").html("Something went wrong. Please contact administrator.");
                            });
                        </script> 
                    ';
                }

                deleteChat($conn);

                echo 
                    '
                        <script>
                            $( function(){
                                setTimeout( function(){
                                    window.location.href = "loginreg/logout.php";
                                }, 1500);
                            });

                        </script> 
                    ';
            }
    }

    }else{
        header("Location: ../admin/dashboard.php");
        exit;
    }
}else{
    header("Location: loginreg/logout.php");
    exit;
}

?>
</body>

</html>