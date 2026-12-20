<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FRS - Feedback</title>
    
    <?php 
        include "./partials/header.php";
        date_default_timezone_set('Asia/Manila');

        $today = date("Y-m-d H:i:s");
    ?>

</head>

<body loading="lazy">

    <div class="title">
        <h6 id="title">Facility Reservation System - Anonymized Demo</h6>
    </div>

    <?php 
        if(isset($_SESSION["log"]) && isset($_SESSION["type"])){

            if($_SESSION["log"] == "" || $_SESSION["log"] == NULL){
                header("Location: ../loginreg/login.php?login=false");
                exit;
            }else if(($_SESSION["log"] !== "" || $_SESSION["log"] !== NULL) && $_SESSION["type"] === "2"){

        include "./partials/nav.php";
    ?>

    <script>
        $(function() {
            $("li #navs-btn").removeClass("active");
            $(".help #navs-btn").removeClass("underline");
            $(".help #navs-btn").addClass("active");
            $("li.guest").css({"display" : "none"});
        });
    </script>

    <div class="feedback" id="feed">
        <div class="help-cont">
            <div class="chats-cont">
                <div class="chats">
                    
                </div>
                <div class="respond">
                    <form id="resform" method="post" target="hidden_iframe">
                        <textarea name="response" id="response"></textarea>
                        <input type="submit" id="send" value="Send">
                    </form>
                    <iframe name="hidden_iframe" style="display:none;"></iframe>
                </div>
            </div>
        </div>
    </div>
    
<?php
    function generateUniqueId($length = 6) {
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
        $charactersLength = strlen($characters);
        $uniqueId = '';

        for ($i = 0; $i < $length; $i++) {
            $uniqueId .= $characters[rand(0, $charactersLength - 1)];
        }

        return $uniqueId;
    }

    if(isset($_POST["response"])){
        if($_POST["response"] !== NULL || $_POST["response"] !== ""){

            $chat = $_POST["response"];
            $user = $_SESSION["log"];

            $info = "SELECT * FROM `accounts` WHERE `username`='$user'";

            $infores = mysqli_query($conn, $info);

            if($infores){
                if(mysqli_num_rows($infores) > 0){
                    $row = mysqli_fetch_assoc($infores);

                    $name = $row["fullname"];
                }
            }

            $select = "SELECT * FROM `help` WHERE `from`='$user'";

            $result = mysqli_query($conn, $select);
            
            if($result){
                if(mysqli_num_rows($result) > 0){
                    $row = mysqli_fetch_assoc($result);
                    $id = $row["unique-id"];
                }else{
                    $id = generateUniqueId();
                }
            }

            $insert = "INSERT INTO `help` (`unique-id`, `from`, `to`, `name`, `chat`, `date_upd`)
            VALUES ('$id', '$user', 'admin', '$name', '$chat', '$today')";

            $resIns = mysqli_query($conn, $insert);
        }
    }

    }else{
        header("Location: ../admin/dashboard.php");
        exit;
    }
}else{
    header("Location: ../loginreg/logout.php");
    exit;
}

?>
</body>

</html>
