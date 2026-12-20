<div class="right-cont">
    <div class="date">
        <span> ALL </span>
    </div>

    <div class="tables">
        <table>
            <tr>
                <th>Time</th>
                <th>Type</th>
                <th>Facility</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        
        <?php

    date_default_timezone_set('Asia/Manila');

            $select = 
            "SELECT
            `id`,
            `name`, 
            `email`, 
            `duration`,
            CASE
                WHEN `duration` = 'N/A' THEN DATE_FORMAT(`start`, '%h:%i %p')
                ELSE CONCAT(
                    DATE_FORMAT(`start`, '%h:%i %p'), 
                    ' - ', 
                    DATE_FORMAT(ADDTIME(`start`, SEC_TO_TIME(`duration` * 3600)), '%h:%i %p')
                )
            END AS `start`,
            `resdate`,
            'Basketball Court' AS `facility`,
            `status` AS `status1`,
            CASE `status` 
            WHEN 1 THEN 'In-Progress' 
            WHEN 2 THEN 'On-Queue' 
            WHEN 3 THEN 'Reserved' 
            WHEN 4 THEN 'Complete' 
            WHEN 5 THEN 'Pending' 
            ELSE 'Cancelled' 
            END AS `status`,
            CASE `type` 
            WHEN 1 THEN 'Individual' 
            ELSE 'Group' 
            END AS `type`, 
            CASE `method` 
            WHEN 1 THEN 'Cash' 
            ELSE 'Gcash' 
            END AS `method`, 
            CASE `borrow`
            WHEN 1 THEN 'Yes'
            ELSE 'No'
            END AS `borrow`,
            `total` 
            FROM `bball_res`
            UNION
            SELECT 
            `id`,
            `name`, 
            `email`, 
            `duration`,
            CASE
                WHEN `duration` = 'N/A' THEN DATE_FORMAT(`start`, '%h:%i %p')
                ELSE CONCAT(
                    DATE_FORMAT(`start`, '%h:%i %p'), 
                    ' - ', 
                    DATE_FORMAT(ADDTIME(`start`, SEC_TO_TIME(`duration` * 3600)), '%h:%i %p')
                )
            END AS `start`,
            `resdate`,
            'Gymnasium' AS `facility`,
            `status` AS `status1`,
            CASE `status` 
            WHEN 1 THEN 'In-Progress'
            WHEN 2 THEN 'On-queue' 
            WHEN 3 THEN 'Reserved' 
            WHEN 4 THEN 'Complete' 
            ELSE 'Pending' 
            END AS `status`, 
            'N/A' AS `type`, 
            CASE `method` 
            WHEN 1 THEN 'Cash' 
            ELSE 'Gcash' 
            END AS `method`, 
            NULL AS `borrow`,
            `total` 
            FROM `gym_res` ORDER BY `id` DESC";
            $result = mysqli_query($conn, $select);

            if(mysqli_num_rows($result) > 0){
                while($row = mysqli_fetch_assoc($result)){

                $time = $row["start"];
                $type = $row["type"];
                $email = $row["email"];
                $facility = $row["facility"];
                $status = $row["status"];
                $name = $row["name"];
                $method = $row["method"];
                $total = $row["total"];
                $id = $row["id"];
                $duration = $row["duration"];
                $borrow = $row["borrow"];
                $resdate = $row["resdate"];
                $status1 = $row["status1"];
                
                ?>
                <tr data-id="<?=$id;?>" data-facility="<?=$facility;?>" data-date="<?=$resdate;?>">
                    <td><?=$time;?></td>
                    <td><?=$type;?></td>
                    <td><?=$facility;?></td>
                    <td><?=$status;?></td>
                    <td>
                        <?php
                            if($facility === "Basketball Court"){
                                $fac = 1;
                            }else{
                                $fac = 2;
                            }

                            if($status1 === "1"){
                                ?>
                                    <a id="stat-btn" href="?end=true&id=<?=$id?>&fac=<?=$fac?>">End</a>
                                <?php
                            }else if($status1 === "2"){
                                ?>
                                    <a id="stat-btn" class="conf" href="?confirm=true&id=<?=$id?>&fac=<?=$fac?>&resdate=<?=$resdate?>&type=<?=$type?>">Start</a>
                                    <a id="stat-btn" href="?cancel=true&id=<?=$id?>&fac=<?=$fac?>">Cancel</a>
                                <?php
                            }else if($status1 === "3"){
                                ?>
                                    <a id="stat-btn" href="?cancel=true&id=<?=$id?>&fac=<?=$fac?>">Cancel</a>
                                <?php
                            }else if($status1 === "5"){
                                ?>
                                    <a id="stat-btn" class="conf" href="?confirm=true&id=<?=$id?>&fac=<?=$fac?>&resdate=<?=$resdate?>&type=<?=$type?>">Confirm</a>
                                    <a id="stat-btn" class="conf" href="?cancel=true&id=<?=$id?>&fac=<?=$fac?>&resdate=<?=$resdate?>">Cancel</a>
                                <?php
                            }else{
                                ?>
                                    -------
                                <?php
                            }
                        ?>
                    </td>
                </tr>
                <div class="res-details" data-facility="Basketball Court" data-id="<?=$id;?>">
                    <div class="details-info">
                        <div class="title">
                            Reservation Details
                            <span> x </span>
                        </div>
                        <div class="info-cont">
                            <p><span> Time: </span> <?=$time;?> </p>
                            <p  style="word-break: break-all"><span> Contact: </span> <?=$email;?> </p>
                            <p><span> Customer: </span> <?=$name;?> </p>
                            <p>&nbsp;</p>
                            <p><span> Status: </span> <?=$status;?> </p>
                            <p><span> Facility: </span> <?=$facility;?> </p>
                            <p><span> Type: </span> <?=$type;?> </p>
                            <p>&nbsp;</p>
                            <p><span> Duration: </span> <?=$duration;?> </p>
                        </div>
                        <div class="pay-info">
                            <div class="pay-title">
                                Payment Information
                            </div>
                            <div class="pay-cont">
                                <p>
                                    <span>
                                        Method:
                                    </span>
                                    <?=$method;?>
                                </p>
                                <p>
                                    <span>
                                        Amount:
                                    </span>
                                    ₱<?=$total;?>
                                </p>
                                <p>
                                    <span>
                                        Borrow Ball: 
                                    </span><?=$borrow;?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="res-details" data-facility="Gymnasium" data-id="<?=$id;?>">
                    <div class="details-info">
                        <div class="title">
                            Reservation Details
                            <span> x </span>
                        </div>
                        <div class="info-cont">
                            <p><span> Time: </span> <?=$time;?> </p>
                            <p style="word-break: break-all"><span> Contact: </span> <?=$email;?> </p>
                            <p><span> Customer: </span> <?=$name;?> </p>
                            <p>&nbsp;</p>
                            <p><span> Status: </span> <?=$status;?> </p>
                            <p><span> Facility: </span> <?=$facility;?> </p>
                        </div>
                        <div class="pay-info">
                            <div class="pay-title">
                                Payment Information
                            </div>
                            <div class="pay-cont">
                                <p>
                                    <span>
                                        Method:
                                    </span>
                                    <?=$method;?>
                                </p>
                                <p>
                                    <span>
                                        Amount:
                                    </span>
                                    ₱<?=$total;?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <?php

                };
            }else{
                ?>
                <tr class="no-reservations" data-date="<?=$resdate;?>">
                    <td colspan="5"> No Reservation yet </td>
                </tr>
                <?php
            }
        ?>
            
        </table>
    </div>
    <div class="btns">
        <div class="right-btn">
            <span id="view"> View </span>
        </div>

        <div class="right-btn">
            <span> Reserve </span>
        </div>
    </div>
</div>

<?php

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

    if(isset($_POST["datesel"])){
        echo "
            <script>
                $( function(){
                    window.location.href = '?submitted';
                });
            </script>
        ";
    }

    if(isset($_GET["confirm"]) && isset($_GET["id"]) && isset($_GET["fac"])){
        if(($_GET["confirm"] !== NULL && $_GET["id"] !== NULL && $_GET["fac"] !== NULL)
        || $_GET["confirm"] !== "" && $_GET["id"] !== "" && $_GET["fac"] !== ""){

            $resdate = $_GET["resdate"];
            $today = date("Y-m-d");

            $id = $_GET["id"];

            if($resdate === $today){
                $resdate = $today;

                $bball = "SELECT COUNT(*) AS `onprog` FROM `bball_res` WHERE `resdate`='$resdate' AND `status` = '1'";
                $ballres = mysqli_query($conn, $bball);
                $onprog = mysqli_fetch_assoc($ballres);
            
                $onq = "SELECT COUNT(*) AS `onqueue` FROM `bball_res` WHERE `resdate`='$resdate' AND `status` = '2'";
                $onqu = mysqli_query($conn, $onq);
                $onqueue = mysqli_fetch_assoc($onqu);
                
                if($onqueue["onqueue"] == 0 && $onprog["onprog"] < $max){
                    $stat = 1;
                }else if($onqueue["onqueue"] == 0 && $onprog["onprog"] >= $max){
                    $stat = 2;
                }else if($onqueue["onqueue"] >= 1 && $onprog["onprog"] < $max){
                    $stat = 1;
                }else if($onqueue["onqueue"] >= 1 && $onprog["onprog"] >= $max){
                    $stat = 3;
                }

                $bball1 = "SELECT COUNT(*) AS `onprog` FROM `gym_res` WHERE `resdate`='$resdate' AND `status` = '1'";
                $ballres1 = mysqli_query($conn, $bball1);
                $onprog1 = mysqli_fetch_assoc($ballres1);
            
                $onq1 = "SELECT COUNT(*) AS `onqueue` FROM `gym_res` WHERE `resdate`='$resdate' AND `status` = '2'";
                $onqu1 = mysqli_query($conn, $onq1);
                $onqueue1 = mysqli_fetch_assoc($onqu1);
            
                
                if($onqueue1["onqueue"] == 0 && $onprog1["onprog"] < $max1){
                    $stat1 = 1;
                }else if($onqueue1["onqueue"] == 0 && $onprog1["onprog"] >= $max1){
                    $stat1 = 2;
                }else if($onqueue1["onqueue"] >= 1 && $onprog1["onprog"] < $max1){
                    $stat1 = 1;
                }else if($onqueue1["onqueue"] >= 1 && $onprog1["onprog"] >= $max1){
                    $stat1 = 3;
                }

                if ($_GET["fac"] === "1") {

                    if ($_GET["confirm"] === "true") {

                        $group = "SELECT * FROM `bball_res` WHERE `type` = '2' AND `resdate`='$resdate' AND `status`='1'";

                        $groupres = mysqli_query($conn, $group);

                        $indiv = "SELECT * FROM `bball_res` WHERE `type` = '1' AND `resdate`='$resdate' AND `status`='1'";

                        $indivres = mysqli_query($conn, $indiv);

                        if($_GET["type"] === "Group"){
                            if (($groupres && mysqli_num_rows($groupres) > 0) || ($indivres && mysqli_num_rows($indivres) > 0)) {
                                $stat = 2;
                                
                                $remind = ($groupres && mysqli_num_rows($groupres) > 0) 
                                    ? "A Group Reservation is currently in-progress. This will go to on-queue." 
                                    : "Individual Reservations are currently in-progress. This will go to on-queue.";
                            
                                echo '
                                    <script>
                                        $(function(){
                                            $("div.remind").fadeIn(1000);
                                            $("div.remind span#message").html("'.$remind.'");
                            
                                            setTimeout(function(){
                                                window.location.href = "../admin/reservation.php";
                                            }, 1800);
                                        });
                                    </script>
                                ';
                            } else {
                                echo '
                                    <script>
                                        $(function(){
                                            window.location.href = "../admin/reservation.php";
                                        });
                                    </script>
                                ';
                            }
                        }else{
                            if ($groupres && mysqli_num_rows($groupres) > 0) {
                                $stat = 2;

                                $remind = "A Group Reservation is currently in-progress. This will go to on-queue.";

                                echo
                                '
                                    <script>
                                        $( function(){
                                            $("div.remind").fadeIn(1000);
                                            $("div.remind span#message").html("'.$remind.'");

                                            setTimeout( function(){
                                                window.location.href = "../admin/reservation.php";
                                            }, 1800);
                                        });
                                    </script> 
                                ';
                            }else{
                                echo '
                                    <script>
                                        $(function(){
                                            window.location.href = "../admin/reservation.php";
                                        });
                                    </script>
                                ';
                            }
                        }

                        $select = "SELECT * FROM `bball_res` WHERE `id`='$id'";
                        $selres = mysqli_query($conn, $select);
                
                        if($selres){
                            if(mysqli_num_rows($selres) > 0){
                                while ($row = mysqli_fetch_assoc($selres)) {
                                    $now = date("H:i:s");
                                    $start_time = $row["start"];
    
                                    if(strtotime($now) >= strtotime($start_time)){
                                        $update = "UPDATE `bball_res` SET `status` = '$stat' WHERE `id` = '$id'";
                                    }else if(strtotime($now) < strtotime($start_time)){
                                        $stat = 2;

                                        $update = "UPDATE `bball_res` SET `status` = '$stat' WHERE `id` = '$id'";
                                    }
    
                                    $result = mysqli_query($conn, $update);
                                }
                            }
                        }
                    }
                }else if($_GET["fac"] === "2"){
                    if($_GET["confirm"] === "true"){
    
                        $select = "SELECT * FROM `gym_res` WHERE `id`='$id'";
                        $selres = mysqli_query($conn, $select);
                
                        if ($selres) {
                            if (mysqli_num_rows($selres) > 0) {
                                while ($row = mysqli_fetch_assoc($selres)) {
                                    $now = date("H:i:s");
                                    $start_time = $row["start"];
    
                                    if (strtotime($now) >= strtotime($start_time)) {
                                        $update = "UPDATE `gym_res` SET `status` = '$stat1' WHERE `id` = '$id'";
                                    } else {
                                        $update = "UPDATE `gym_res` SET `status` = '2' WHERE `id` = '$id'";
                                    }
                
                                    $result = mysqli_query($conn, $update);
                
                                    if ($result) {
                                        echo '
                                            <script>
                                                $(function(){
                                                    window.location.href = "../admin/reservation.php";
                                                });
                                            </script>
                                        ';
                                    }
                                }
                            }
                        }
                    }
                    
                }else{
                    echo 
                        '
                            <script>
                                $( function(){
                                    window.location.href = "../admin/reservation.php";
                                });
                            </script>
                        ';
                }
            }else{
                $stat = 3;
                $stat1 = 3;

                if($_GET["fac"] === "1"){
                    if($_GET["confirm"] === "true"){
                        $update = "UPDATE `bball_res` SET `status` = '$stat' WHERE `id`='$id'";
    
                        $result = mysqli_query($conn, $update);
        
                        if($result){
                            echo 
                            '
                                <script>
                                    $( function(){
                                        window.location.href = "../admin/reservation.php";
                                    });
                                </script>
                            ';
                        }
                    }
                }else if($_GET["fac"] === "2"){
                    if($_GET["confirm"] === "true"){
                        $update = "UPDATE `gym_res` SET `status` = '$stat1' WHERE `id`='$id'";
    
                        $result = mysqli_query($conn, $update);
        
                        if($result){
                            echo 
                            '
                                <script>
                                    $( function(){
                                        window.location.href = "../admin/reservation.php";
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
                                    window.location.href = "../admin/reservation.php";
                                });
                            </script>
                        ';
                }
            }
        }
    }

    if(isset($_GET["end"]) && isset($_GET["id"]) && isset($_GET["fac"])){
        if(($_GET["end"] !== NULL && $_GET["id"] !== NULL && $_GET["fac"] !== NULL)
        || $_GET["end"] !== "" && $_GET["id"] !== "" && $_GET["fac"] !== ""){

            $id = $_GET["id"];

            if($_GET["fac"] === "1"){
                if($_GET["end"] === "true"){
                    $update = "UPDATE `bball_res` SET `status` = '4' WHERE `id`='$id'";

                    $result = mysqli_query($conn, $update);
    
                    if($result){
                        echo 
                        '
                            <script>
                                $( function(){
                                    window.location.href = "../admin/reservation.php";
                                });
                            </script>
                        ';
                    }
                }
            }else if($_GET["fac"] === "2"){
                if($_GET["end"] === "true"){
                    $update = "UPDATE `gym_res` SET `status` = '4' WHERE `id`='$id'";

                    $result = mysqli_query($conn, $update);
    
                    if($result){
                        echo 
                        '
                            <script>
                                $( function(){
                                    window.location.href = "../admin/reservation.php";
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
                                window.location.href = "../admin/reservation.php";
                            });
                        </script>
                    ';
            }
        }
    }

    if(isset($_GET["cancel"]) && isset($_GET["id"]) && isset($_GET["fac"])){
        if(($_GET["cancel"] !== NULL && $_GET["id"] !== NULL && $_GET["fac"] !== NULL)
        || $_GET["cancel"] !== "" && $_GET["id"] !== "" && $_GET["fac"] !== ""){

            $id = $_GET["id"];

            if($_GET["fac"] === "1"){
                if($_GET["cancel"] === "true"){
                    $update = "DELETE FROM `bball_res` WHERE `id`='$id'";

                    $result = mysqli_query($conn, $update);
    
                    if($result){
                        echo 
                        '
                            <script>
                                $( function(){
                                    window.location.href = "../admin/reservation.php";
                                });
                            </script>
                        ';
                    }
                }
            }else if($_GET["fac"] === "2"){
                if($_GET["cancel"] === "true"){
                    $update = "DELETE FROM `gym_res` WHERE `id`='$id'";

                    $result = mysqli_query($conn, $update);
    
                    if($result){
                        echo 
                        '
                            <script>
                                $( function(){
                                    window.location.href = "../admin/reservation.php";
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
                                window.location.href = "../admin/reservation.php";
                            });
                        </script>
                    ';
            }
        }
    }

?>