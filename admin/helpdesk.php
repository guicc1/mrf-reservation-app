<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ADMIN - Helpdesk</title>
    
    <?php
        include "./partials/header.php";
    ?>

</head>

<body loading="lazy">

    <?php 

        date_default_timezone_set('Asia/Manila');

        $today = date("Y-m-d H:i:s");

    if(isset($_SESSION["log"]) && isset($_SESSION["type"])){

        if($_SESSION["log"] == "" || $_SESSION["log"] == NULL){
            header("Location: ../loginreg/login.php?login=false");
            exit;
        }else if(($_SESSION["log"] !== "" || $_SESSION["log"] !== NULL) && $_SESSION["type"] === "1"){

        include "./partials/nav.php";
    ?>

    <script>
        $(function() {
            $("ul a").removeClass("active");
            $(".help").addClass("active");
        });
    </script>

    <div class="feeds conts">
        <div class="helpdesk">
            <div class="help-title">
                <span> HELPDESK </span>
                <span></span>
            </div>
            <div class="help-cont">
                <div class="convos">
                    <?php
                        $select = "SELECT h.*
                        FROM `help` h
                        JOIN (
                            SELECT `unique-id`, MAX(`date_upd`) AS max_date
                            FROM `help`
                            GROUP BY `unique-id` 
                        ) AS last_updates ON h.`unique-id` = last_updates.`unique-id` AND h.`date_upd` = last_updates.max_date ORDER BY `date_upd` DESC";
                        $result = mysqli_query($conn, $select);

                        if($result){
                            if(mysqli_num_rows($result) > 0){
                                while($row = mysqli_fetch_assoc($result)){

                                    $uniq = $row["unique-id"];

                                    $date_upd = strtotime($row["date_upd"]);
                                    $currentDate = strtotime(date("Y-m-d"));
                                    $daysDifference = abs(($currentDate - strtotime(date("Y-m-d", $date_upd))) / (60 * 60 * 24));

                                    if (date("Y-m-d", $date_upd) === date("Y-m-d")) {
                                        $date = date("h:i A", $date_upd);
                                    } 
                                    elseif ($daysDifference <= 5 && date("m", $date_upd) === date("m") && date("Y", $date_upd) === date("Y")) {
                                        $date = date("D \\a\\t h:i A", $date_upd);
                                    } 
                                    elseif (date("Y", $date_upd) === date("Y")) {
                                        $date = date("M d \\a\\t h:i A", $date_upd);
                                    } 
                                    else {
                                        $date = date("M d, Y \\a\\t h:i A", $date_upd);
                                    }

                                    ?>
                                        <div class="chat" data-id="<?=$row["unique-id"]?>">
                                            <div class="headers">
                                                <span class="name">
                                                    <?=$row["name"]?>
                                                </span>
                                                <span class="datetime">
                                                    <?=$date?>
                                                </span>
                                            </div>
                                            <div class="msg-sum">
                                                <?php
                                                    if($row["from"] === "admin"){
                                                        $firstName = "You";
                                                    }else{
                                                        $fullName = $row["name"];
                                                        $firstName = explode(" ", $fullName)[0];
                                                    }
                                                ?>
                                                <?=$firstName?> : <?=$row["chat"]?> <i style="font-size: .6rem"> (most recent at <?=$date?>)</i>
                                            </div>
                                        </div>
                                    <?php
                                }
                            }else{
                                echo "No chats available";
                            }
                        }
                    ?>
                </div>
                <div class="chats-cont">
                    <div class="chats">
                        
                    </div>
                    <div class="respond">
                        <form id="helpform" method="post" target="hidden_iframe">
                            <textarea name="response" id="response"></textarea>
                            <input type="submit" id="send" value="Send">
                        </form>
                        <iframe name="hidden_iframe" style="display:none;"></iframe>
                    </div>
                </div>
            </div>
        </div>

        <?php
            if(isset($_POST["response"])){
                if($_POST["response"] !== NULL || $_POST["response"] !== ""){

                    $id = $_GET["id"];
                    $chat = $_POST["response"];

                    $select = "SELECT * FROM `help` WHERE `unique-id`='$id' AND `from` != 'admin'";

                    $result = mysqli_query($conn, $select);
                    
                    if($result){
                        if(mysqli_num_rows($result) > 0){
                            $row = mysqli_fetch_assoc($result);
                            $name = $row["name"];
                            $to = $row["from"];
                        }
                    }

                    $insert = "INSERT INTO `help` (`unique-id`, `from`, `to`, `name`, `chat`, `date_upd`)
                    VALUES ('$id', 'admin', '$to', '$name', '$chat', '$today')";

                    $resIns = mysqli_query($conn, $insert);
                }
            }
        ?>
    </div>
<?php

    }else{
        header("Location: ../index.php");
        exit;
    }
}else{
    header("Location: ../loginreg/login.php");
    exit;
}

?>
</body>

</html>