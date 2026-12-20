<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FRS - Dashboard</title>
    
    <?php 
        include "./partials/header.php";

        error_reporting(0);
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

<body loading="lazy">

<div class="loading-screen">
    <div class="screen">
        <img src="assets/logo.png"/>
    </div>
</div>

<div id="divInstallApp">
</div>

    <div class="title">
        <h6 id="title">Facility Reservation System - Anonymized Demo</h6>
    </div>

    <?php

    date_default_timezone_set('Asia/Manila');

    $today = date("Y-m-d");

    $_SESSION["accept"] = true;
    unset($_SESSION["permid"]);

    if(isset($_SESSION["log"]) && isset($_SESSION["type"])){

            if(isset($_GET["loaded"])){
                if($_GET["loaded"] === "true"){
                    $_SESSION["loaded"] = true;
                    ?>
                        <script>
                            setTimeout(function () {
                                let url = new URL(window.location.href);
                                url.searchParams.delete("loaded");
                            }, 2100);
                        </script>
                    <?php
                }
            }
        
            if($_SESSION["loaded"]){
                if($_SESSION["loaded"] === true){
                    ?>
                        <style>
                            div.loading-screen{
                                display: none;
                            }
                        </style>
        
                        <script>
                            let url = new URL(window.location.href);
                            url.searchParams.delete("loaded");
                        </script>
                    <?php
                }else{
                    ?>
                        <style>
                            div.loading-screen{
                                display: block;
                            }
                        </style>
        
                        <script>
                            setTimeout(function () {
                                $("div.loading-screen").fadeOut(100);
        
                                let url = new URL(window.location.href);
                                url.searchParams.delete("loaded");
        
                                url.searchParams.set("loaded", "true");
        
                                window.history.replaceState(null, null, url.toString());
                            }, 2100);
                        </script>
                    <?php
                }
            }

            if($_SESSION["log"] == "" || $_SESSION["log"] == NULL){
                header("Location: ../loginreg/login.php?login=false");
                exit;
            }else if(($_SESSION["log"] !== "" || $_SESSION["log"] !== NULL) && $_SESSION["type"] === "2"){

        include "./partials/nav.php";

        $onqueues = "SELECT
        'Basketball Court' AS `facility`,
        `start`,
        CASE `type`
        WHEN 1 THEN 'Individual'
        ELSE 'Group'
        END AS `type`
        FROM `bball_res` WHERE `resdate`= '$today' AND `status`='2'
        UNION
        SELECT
        'Gymnasium' AS `facility`,
        `start`,
        'N/A' AS `type`
        FROM `gym_res` WHERE `resdate`= '$today' AND `status`='2'";
        $onq = mysqli_query($conn, $onqueues);

        $selmax = "SELECT * FROM `facility` WHERE `id` = '1'";
        $resmax = mysqli_query($conn, $selmax);

        $gymmax = "SELECT * FROM `facility` WHERE `id` = '2'";
        $gymax = mysqli_query($conn, $gymmax);

        if($resmax){
            if(mysqli_num_rows($resmax) > 0){
                $max = mysqli_fetch_assoc($resmax);
                $max = $max["max"];
            }else{
                $max = 0;
            }
        }

        if($gymax){
            if(mysqli_num_rows($gymax) > 0){
                $max1 = mysqli_fetch_assoc($gymax);
                $max1 = $max1["max"];
            }else{
                $max1 = 0;
            }
        }

        $group = "SELECT * FROM `bball_res` WHERE `type`= '2' AND `status`='1'";

        $groupres = mysqli_query($conn, $group);

        if($groupres){
            if(mysqli_num_rows($groupres) > 0){
                $reserves = "<strong style='font-size: 1rem;'> Occupied </strong>";
            }else{
                $select = "SELECT *, COUNT(`id`) AS `reserves` FROM `bball_res` WHERE `resdate`= '$today' AND `status`='1'";
                $result = mysqli_query($conn, $select);
        
                if($result){
                    if(mysqli_num_rows($result) > 0){
                        $row = mysqli_fetch_assoc($result);
                        $res = $row["reserves"];

                        $reserves = "<strong>".$res."</strong>/". $max;
                    }else{
                        $reserves = "<strong> 0 </strong>/". $max;
                    }
                }
            }
        }
        
        $select1 = "SELECT *, COUNT(`id`) AS `reserves` FROM `gym_res` WHERE `resdate`= '$today' AND `status`='1'";
        $result1 = mysqli_query($conn, $select1);

        if($result1){
            if(mysqli_num_rows($result1) > 0){
                $row = mysqli_fetch_assoc($result1);
                $reserves1 = $row["reserves"];
            }else{
                $reserves1 = 0;
            }
        }
    ?>

    <script>
        $(function() {
            $("li #navs-btn").removeClass("active");
            $(".dash #navs-btn").removeClass("underline");
            $(".dash #navs-btn").addClass("active");
            $("li.guest").css({"display" : "none"});
        });
    </script>

    <div class="home-content" id="home">
        <div class="separator1">
            <div class="conts first">
                        <p style="text-align: center;">
                            On-going Reservations <br>
                            <i style="font-size: .7rem; color: gray;"> Today Only </i>
                        </p>
                <div class="tops">
                    <div class="count">
                        <span style="color: gray; font-size: .7rem">
                            (Basketball Court Player Count)
                        </span>
                        <span>
                            <?=$reserves?>
                        </span>
                    </div>
                    <div class="count">
                        <span style="color: gray; font-size: .7rem">
                            (Gymnasium Customer Count)
                        </span>
                        <span>
                            <strong><?=$reserves1?></strong>/<?=$max1?>
                        </span>
                    </div>
                </div>
                <div class="onqueues">
                    <table>
                        <tr>
                            <td colspan="3">ON QUEUES</td>
                        </tr>
                        <tr>
                            <th>Facility</th>
                            <th>Time</th>
                            <th>Type</th>
                        </tr>
                        <?php
                        if($onq){
                            if(mysqli_num_rows($onq) > 0){
                                while($queue = mysqli_fetch_assoc($onq)){
                                    ?>
                                    <tr>
                                        <td><?=$queue["facility"]?></td>
                                        <td><?=date("g:i A", strtotime($queue["start"]));?></td>
                                        <td><?=$queue["type"];?></td>
                                    </tr>
                                    <?php
                                }
                            }else{
                                ?>
                                    <tr>
                                        <td colspan="3"> No reservations are on-queues</td>
                                    </tr>
                                <?php
                            }
                            
                        }
                        ?>
                        
                    </table>
                </div>

            </div>

            <?php
                $select = "SELECT * FROM `extras` WHERE `id`='1'";
                $result = mysqli_query($conn, $select);

                if($result){
                    if(mysqli_num_rows($result) > 0 ){
                        while($announce = mysqli_fetch_assoc($result)){
                            $datepost = date("F d, Y", strtotime($announce["date_posted"]));
                            $post = $announce["text"];
                            $style = "";
                        }
                    }else{
                        $datepost = "";
                        $post = "No announcement yet!";
                        $style = "font-size: .8rem;";
                    }
                    
                }

                $select1 = "SELECT * FROM `extras` WHERE `id`='2'";
                $result1 = mysqli_query($conn, $select1);

                if($result1){
                    if(mysqli_num_rows($result1) > 0 ){
                        while($rules = mysqli_fetch_assoc($result1)){
                            $rule = $rules["text"];
                            $style1 = "";
                        }
                    }else{
                        $datepost = "";
                        $rule = "No announcement yet!";
                        $style1 = "font-size: .8rem;";
                    }
                    
                }
            ?>

            <div class="conts second">
                
                <div class="title">
                    <span>
                        <img src="./assets/announce.png" width="20" alt="<>"> Announcement
                    </span>
                    <span >
                        <?=$datepost?>
                    </span>
                </div>
                <div class="announce">
                    <div class="content" style="<?=$style?>">
                        <?=$post?>
                    </div>
                </div>
            </div>
        </div>

        <div class="separator1">
            <div class="conts third" style="<?=$style1?>">
                <?=$rule?>
            </div>

            <div class="conts fourth">
                <span style="text-align: center; display: block; font-weight: bold; color: #CC3A40;">
                    Establishment Photos
                </span>
                <div class="content">
                    <div class="photos">
                        <img src="./assets/logo.png"/>
                        <img src="./assets/logo.png"/>
                        <img src="./assets/logo.png"/>
                        <img src="./assets/logo.png"/>
                        <img src="./assets/logo.png"/>
                        <img src="./assets/logo.png"/>
                        <img src="./assets/logo.png"/>
                        <img src="./assets/logo.png"/>
                        <img src="./assets/logo.png"/>
                        <img src="./assets/logo.png"/>
                        <img src="./assets/logo.png"/>
                        <img src="./assets/logo.png"/>
                        <img src="./assets/logo.png"/>
                        <img src="./assets/logo.png"/>
                        <img src="./assets/logo.png"/>
                        <img src="./assets/logo.png"/>
                        <img src="./assets/logo.png"/>
                    </div>
                    <div class="display">
                        <span> x </span>
                        <div class="img">
                            <img src="./assets/logo.png">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php

    }else{
        header("Location: ../admin/dashboard.php");
        exit;
    }
}
else{

    if(isset($_GET["loaded"])){
        if($_GET["loaded"] === "true"){
            $_SESSION["loaded"] = true;
            ?>
                <script>
                    setTimeout(function () {
                        let url = new URL(window.location.href);
                        url.searchParams.delete("loaded");
                    }, 2100);
                </script>
            <?php
        }
    }

    if($_SESSION["loaded"]){
        if($_SESSION["loaded"] === true){
            ?>
                <style>
                    div.loading-screen{
                        display: none;
                    }
                </style>

                <script>
                    let url = new URL(window.location.href);
                    url.searchParams.delete("loaded");
                </script>
            <?php
        }else{
            ?>
                <style>
                    div.loading-screen{
                        display: block;
                    }
                </style>

                <script>
                    setTimeout(function () {
                        $("div.loading-screen").fadeOut(100);

                        let url = new URL(window.location.href);
                        url.searchParams.delete("loaded");

                        url.searchParams.set("loaded", "true");

                        window.history.replaceState(null, null, url.toString());
                    }, 2100);
                </script>
            <?php
        }
    }

    include "./partials/nav.php";

        $onqueues = "SELECT
        'Basketball Court' AS `facility`,
        `start`,
        CASE `type`
        WHEN 1 THEN 'Individual'
        ELSE 'Group'
        END AS `type`
        FROM `bball_res` WHERE `resdate`= '$today' AND `status`='2'
        UNION
        SELECT
        'Gymnasium' AS `facility`,
        `start`,
        'N/A' AS `type`
        FROM `gym_res` WHERE `resdate`= '$today' AND `status`='2'";
        $onq = mysqli_query($conn, $onqueues);

        $selmax = "SELECT * FROM `facility` WHERE `id` = '1'";
        $resmax = mysqli_query($conn, $selmax);

        $gymmax = "SELECT * FROM `facility` WHERE `id` = '2'";
        $gymax = mysqli_query($conn, $gymmax);

        if($resmax){
            if(mysqli_num_rows($resmax) > 0){
                $max = mysqli_fetch_assoc($resmax);
                $max = $max["max"];
            }else{
                $max = 0;
            }
        }

        if($gymax){
            if(mysqli_num_rows($gymax) > 0){
                $max1 = mysqli_fetch_assoc($gymax);
                $max1 = $max1["max"];
            }else{
                $max1 = 0;
            }
        }

        $group = "SELECT * FROM `bball_res` WHERE `type`= '2' AND `status`='1'";

        $groupres = mysqli_query($conn, $group);

        if($groupres){
            if(mysqli_num_rows($groupres) > 0){
                $reserves = "<strong style='font-size: 1rem;'> Occupied </strong>";
            }else{
                $select = "SELECT *, COUNT(`id`) AS `reserves` FROM `bball_res` WHERE `resdate`= '$today' AND `status`='1'";
                $result = mysqli_query($conn, $select);
        
                if($result){
                    if(mysqli_num_rows($result) > 0){
                        $row = mysqli_fetch_assoc($result);
                        $res = $row["reserves"];

                        $reserves = "<strong>".$res."</strong>/". $max;
                    }else{
                        $reserves = "<strong> 0 </strong>/". $max;
                    }
                }
            }
        }
        
        $select1 = "SELECT *, COUNT(`id`) AS `reserves` FROM `gym_res` WHERE `resdate`= '$today' AND `status`='1'";
        $result1 = mysqli_query($conn, $select1);

        if($result1){
            if(mysqli_num_rows($result1) > 0){
                $row = mysqli_fetch_assoc($result1);
                $reserves1 = $row["reserves"];
            }else{
                $reserves1 = 0;
            }
        }
    ?>

    <script>
        $(function() {
            $("li #navs-btn").removeClass("active");
            $(".dash #navs-btn").removeClass("underline");
            $(".dash #navs-btn").addClass("active");
            $("li.acc").css({"display" : "none"});
        });
    </script>

    <div class="home-content" id="home">
        <div class="separator1">
            <div class="conts first">
                        <p style="text-align: center;">
                            On-going Reservations <br>
                            <i style="font-size: .7rem; color: gray;"> Today Only </i>
                        </p>
                <div class="tops">
                    <div class="count">
                        <span style="color: gray; font-size: .7rem">
                            (Basketball Court Player Count)
                        </span>
                        <span>
                            <?=$reserves?>
                        </span>
                    </div>
                    <div class="count">
                        <span style="color: gray; font-size: .7rem">
                            (Gymnasium Customer Count)
                        </span>
                        <span>
                            <strong><?=$reserves1?></strong>/<?=$max1?>
                        </span>
                    </div>
                </div>
                <div class="onqueues">
                    <table>
                        <tr>
                            <td colspan="3">ON QUEUES</td>
                        </tr>
                        <tr>
                            <th>Facility</th>
                            <th>Time</th>
                            <th>Type</th>
                        </tr>
                        <?php
                        if($onq){
                            if(mysqli_num_rows($onq) > 0){
                                while($queue = mysqli_fetch_assoc($onq)){
                                    ?>
                                    <tr>
                                        <td><?=$queue["facility"]?></td>
                                        <td><?=date("g:i A", strtotime($queue["start"]));?></td>
                                        <td><?=$queue["type"];?></td>
                                    </tr>
                                    <?php
                                }
                            }else{
                                ?>
                                    <tr>
                                        <td colspan="3"> No reservations are on-queues</td>
                                    </tr>
                                <?php
                            }
                            
                        }
                        ?>
                        
                    </table>
                </div>

            </div>

            <?php
                $select = "SELECT * FROM `extras` WHERE `id`='1'";
                $result = mysqli_query($conn, $select);

                if($result){
                    if(mysqli_num_rows($result) > 0 ){
                        while($announce = mysqli_fetch_assoc($result)){
                            $datepost = date("F d, Y", strtotime($announce["date_posted"]));
                            $post = $announce["text"];
                            $style = "";
                        }
                    }else{
                        $datepost = "";
                        $post = "No announcement yet!";
                        $style = "font-size: .8rem;";
                    }
                    
                }

                $select1 = "SELECT * FROM `extras` WHERE `id`='2'";
                $result1 = mysqli_query($conn, $select1);

                if($result1){
                    if(mysqli_num_rows($result1) > 0 ){
                        while($rules = mysqli_fetch_assoc($result1)){
                            $rule = $rules["text"];
                            $style1 = "";
                        }
                    }else{
                        $datepost = "";
                        $rule = "No announcement yet!";
                        $style1 = "font-size: .8rem;";
                    }
                    
                }
            ?>

            <div class="conts second">
                
                <div class="title">
                    <span>
                        <img src="./assets/announce.png" width="20" alt="<>"> Announcement
                    </span>
                    <span >
                        <?=$datepost?>
                    </span>
                </div>
                <div class="announce">
                    <div class="content" style="<?=$style?>">
                        <?=$post?>
                    </div>
                </div>
            </div>
        </div>

        <div class="separator1">
            <div class="conts third" style="<?=$style1?>">
                <?=$rule?>
            </div>
            <div class="conts fourth">
                <span style="text-align: center; display: block; font-weight: bold; color: #CC3A40;">
                    Establishment Photos
                </span>
                <div class="content">
                    <div class="photos">
                        <img src="./assets/logo.png"/>
                        <img src="./assets/logo.png"/>
                        <img src="./assets/logo.png"/>
                        <img src="./assets/logo.png"/>
                        <img src="./assets/logo.png"/>
                        <img src="./assets/logo.png"/>
                        <img src="./assets/logo.png"/>
                        <img src="./assets/logo.png"/>
                        <img src="./assets/logo.png"/>
                        <img src="./assets/logo.png"/>
                        <img src="./assets/logo.png"/>
                        <img src="./assets/logo.png"/>
                        <img src="./assets/logo.png"/>
                        <img src="./assets/logo.png"/>
                        <img src="./assets/logo.png"/>
                        <img src="./assets/logo.png"/>
                        <img src="./assets/logo.png"/>
                    </div>
                    <div class="display">
                        <span> x </span>
                        <div class="img">
                            <img src="./assets/logo.png">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php
}

?>
</body>

</html>