<div class="track-cont">
    <form method="post">
    <table>
        <tr>
            <th>Facility</th>
            <th>Status</th>
            <th>Date</th>
            <th>Type</th>
            <th>Start Time</th>
            <th>Duration</th>
            <th>Actions</th>
        </tr>
        <?php
            $email = $_SESSION["email"];

            $fetch = 
            "SELECT
            `id`,
            `name`, 
            `email`, 
            `start`,
            CASE `duration`
            WHEN 'N/A' THEN 'No Limit'
            WHEN 1 THEN CONCAT(`duration`, ' hour')
            ELSE CONCAT(`duration`, ' hours')
            END AS `duration`,
            `resdate`,
            'Basketball Court' AS `facility`, 
            `status` AS `status1`,
            CASE `status` 
            WHEN 1 THEN 'In-Progress' 
            WHEN 2 THEN 'On-Queue' 
            WHEN 3 THEN 'Reserved' 
            WHEN 4 THEN 'Complete' 
            ELSE 'Pending' 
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
            WHERE `email` = '".$email."'
            UNION 
            SELECT 
            `id`,
            `name`, 
            `email`, 
            `start`,
            CASE `duration`
            WHEN 'N/A' THEN 'No Limit'
            WHEN 1 THEN CONCAT(`duration`, ' hour')
            ELSE CONCAT(`duration`, ' hours')
            END AS `duration`,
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
            FROM `gym_res`
            WHERE `email` = '".$email."'
            ORDER BY `resdate` DESC, `start` DESC";

        $result = mysqli_query($conn, $fetch);

        if($result){
            if(mysqli_num_rows($result) > 0){
                while($row = mysqli_fetch_assoc($result)){

                    $row["start"] = date("g:i A", strtotime($row["start"]));

                    ?>

                        <tr>
                            <td><?=$row["facility"];?></td>
                            <td><?=$row["status"];?></td>
                            <td><?=$row["resdate"];?></td>
                            <td><?=$row["type"];?></td>
                            <td><?php
                            if($row["facility"] == "Basketball Court" && $row["type"] === "Group"){
                                echo $row["start"];
                            }else if($row["facility"] == "Basketball Court" && $row["type"] === "Individual"){
                                echo $row["start"];
                            }else{
                                echo $row["start"];
                            }
                            ?></td>
                            <td><?=$row["duration"];?></td>
                            <td>
                            <?php
                                if($row["status"] === "In-Progress"){
                                    ?>
                                        
                                        <input type="button" data-facility="<?=$row["facility"];?>" data-id="<?=$row["id"];?>" value="View" name="view-onprog" id="onprog">
                                    <?php
                                        $_SESSION["s"] = "display: block";

                                }else if(($row["status"] === "Reserved") || ($row["status"] === "On-Queue")){
                                    ?>
                                        
                                        <input type="button" data-facility="<?=$row["facility"];?>" data-id="<?=$row["id"];?>" value="View" name="view-onprog" id="onprog">
                                        <a href="tracker.php?id=<?=$row["id"]?>&facility=<?=$row["facility"]?>&delete=yes" id="cancel"><input type="button" value="Cancel" name="cancel" id="cancel"></a>
                                    <?php
                                        $_SESSION["s"] = "display: none";

                                }else if($row["status"] === "Pending"){
                                    ?>
                                        <input type="button" data-facility="<?=$row["facility"];?>" data-id="<?=$row["id"];?>" value="View" name="view-onprog" id="onprog">
                                        <a href="tracker.php?id=<?=$row["id"]?>&facility=<?=$row["facility"]?>&delete=yes" id="cancel"><input type="button" value="Cancel" name="cancel" id="cancel"></a>
                                    <?php

                                        $_SESSION["s"] = "display: none";

                                }else{
                                    ?>
                                        <a href="feedback.php?facility=<?=$row["facility"]?>&id=<?=$row["id"];?>">Feedback</a></td>
                                    <?php

                                        $_SESSION["s"] = "display: none";

                                }
                            ?>    

                        </tr>

<div class="res-details" data-id="<?=$row["id"]?>" data-facility="Gymnasium">
    <div class="details-info">
        <div class="title">
            Reservation Details
            <span> x </span>
        </div>
        <div class="info-cont">
            <p><span> Start Time: <?=$row["start"]?> </span> </p>
            <p>&nbsp;</p>
            <p><span> Status: </span> <?=$row["status"]?> </p>
            <p><span> Facility: </span> <?=$row["facility"]?> </p>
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
                    <?=$row["method"]?>
                </p>
                <p>
                    <span>
                        Amount:
                    </span>
                    ₱ <?=$row["total"]?>
                </p>
            </div>
        </div>
        <a id="out" href="../tracker.php?id=<?=$row["id"]?>&facility=<?=$row["facility"]?>&out=yes"><input type="button" name="out" id="out" value="Out" style="<?=$_SESSION["s"]?>"/></a>
    </div>
</div>

<div class="res-details" data-id="<?=$row["id"]?>" data-facility="Basketball Court">
    <div class="details-info">
        <div class="title">
            Reservation Details
            <span> x </span>
        </div>
        <div class="info-cont">
            <p><span> Start Time: </span> <?=$row["start"]?> </p>
            <p>&nbsp;</p>
            <p><span> Status: </span> <?=$row["status"]?> </p>
            <p><span> Facility: </span> <?=$row["facility"]?> </p>
            <p><span> Type: </span> <?=$row["type"]?> </p>
            <p>&nbsp;</p>
            <p><span> Duration: </span> <?=$row["duration"]?> </p>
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
                    <?=$row["method"]?>
                </p>
                <p>
                    <span>
                        Amount:
                    </span>
                    ₱ <?=$row["total"]?>
                </p>
                <p>
                    <span>
                        Borrow Ball: 
                    </span>
                    <?=$row["borrow"]?>
                </p>
            </div>
        </div>
        <a id="out" href="../tracker.php?id=<?=$row["id"]?>&facility=<?=$row["facility"]?>&out=yes"><input type="button" name="out" id="out" value="Out" style="<?=$_SESSION["s"]?>"/></a>
    </div>
</div>
                            <?php
                        }
                    }else{
                        ?>
                            <tr>
                                <td colspan="7">Nothing to show here</td>
                            </tr>
                        <?php
                    }
                }
        ?>
    </table>
    </form>
</div>

<?php

    if(isset($_GET["id"]) && isset($_GET["facility"]) && isset($_GET["delete"])){
        if(($_GET["id"] !== NULL && $_GET["facility"] !== NULL) &&
        ($_GET["id"] !== "" && $_GET["facility"] !== "") && $_GET["delete"] === "yes"){
            $id = $_GET["id"];
            $facility = $_GET["facility"];

            if($facility === "Basketball Court"){
                $delete = "DELETE FROM `bball_res` WHERE `id`='$id'";
                $result = mysqli_query($conn, $delete);

                if($result){
                    ?>
                        <script>
                            $( function(){
                                window.location.href = "../tracker.php";
                            });
                        </script>
                    <?php
                }
            }else if($facility === "Gymnasium"){
                $delete = "DELETE FROM `gym_res` WHERE `id`='$id'";
                $result = mysqli_query($conn, $delete);

                if($result){
                    ?>
                        <script>
                            $( function(){
                                window.location.href = "../tracker.php";
                            });
                        </script>
                    <?php
                }
            }
        }else{
            ?>
                <script>
                    $( function(){
                        window.location.href = "../tracker.php";
                    });
                </script>
            <?php
        }
    }

    if(isset($_GET["id"]) && isset($_GET["facility"]) && isset($_GET["out"])){
        if(($_GET["id"] !== NULL && $_GET["facility"] !== NULL) &&
        ($_GET["id"] !== "" && $_GET["facility"] !== "") && $_GET["out"] === "yes"){
            $id = $_GET["id"];
            $facility = $_GET["facility"];

            if($facility === "Basketball Court"){
                $update = "UPDATE `bball_res` SET `status`='4' WHERE `id`='$id'";
                $result = mysqli_query($conn, $update);

                if($result){
                    ?>
                        <script>
                            $( function(){
                                window.location.href = "../tracker.php";
                            });
                        </script>
                    <?php
                }
            }else if($facility === "Gymnasium"){
                $update = "UPDATE `gym_res` SET `status`='4' WHERE `id`='$id'";
                $result = mysqli_query($conn, $update);

                if($result){
                    ?>
                        <script>
                            $( function(){
                                window.location.href = "../tracker.php";
                            });
                        </script>
                    <?php
                }
            }
        }else{
            ?>
                <script>
                    $( function(){
                        window.location.href = "../tracker.php";
                    });
                </script>
            <?php
        }
    }
?>