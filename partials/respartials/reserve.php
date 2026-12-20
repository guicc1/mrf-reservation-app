<?php
date_default_timezone_set('Asia/Manila');
$currentDate = date("Y-m-d");
$email = $_SESSION["email"];

?>

<div class="res-cont">
            <div class="left">
                <div class="on-data">
                    <table>
                        <tr>
                            <th>Facility</th>
                            <th>Time</th>
                            <th>Duration</th>
                            <th>Status</th>
                        </tr>
                        <?php
                            $fetch = 
                            "SELECT `resdate`, 'Basketball Court' AS `facility`, `start`,
                            
                            CASE `status`
                            WHEN 1 THEN 'In-Progress'
                            WHEN 2 THEN 'On-Queue'
                            ELSE 'Reserved'
                            END AS `status`,

                            CASE `duration`
                            WHEN 'N/A' THEN 'No Limit'
                            WHEN `duration` = 1 THEN CONCAT(`duration`, ' hour')
                            ELSE CONCAT(`duration`, ' hours')
                            END AS `duration`,

                            CASE
                                WHEN `duration` = 'N/A' THEN DATE_FORMAT(`start`, '%h:%i %p')
                                ELSE CONCAT(
                                    DATE_FORMAT(`start`, '%h:%i %p'), 
                                    ' - ', 
                                    DATE_FORMAT(ADDTIME(`start`, SEC_TO_TIME(`duration` * 3600)), '%h:%i %p')
                                )
                            END AS `end_time`

                            FROM `bball_res`
                            WHERE `status` = '1' OR `status` = '2' OR `status` = '3'
                            UNION 
                            SELECT `resdate`, 'Gymnasium' AS `facility`, `start`,

                            CASE `status`
                            WHEN 1 THEN 'In-Progress'
                            WHEN 2 THEN 'On-Queue'
                            ELSE 'Reserved'
                            END AS `status`,

                            CASE `duration`
                            WHEN 'N/A' THEN 'No Limit'
                            WHEN `duration` = 1 THEN CONCAT(`duration`, ' hour')
                            ELSE CONCAT(`duration`, ' hours')
                            END AS `duration`,
                            
                            CASE
                                WHEN `duration` = 'N/A' THEN DATE_FORMAT(`start`, '%h:%i %p')
                                ELSE CONCAT(
                                    DATE_FORMAT(`start`, '%h:%i %p'), 
                                    ' - ', 
                                    DATE_FORMAT(ADDTIME(`start`, SEC_TO_TIME(`duration` * 3600)), '%h:%i %p')
                                )
                            END AS `end_time`
                            
                            FROM `gym_res`
                            WHERE `status` = '1' OR `status` = '2' OR `status` = '3'";

                                $result = mysqli_query($conn, $fetch);

                                if($result){
                                if(mysqli_num_rows($result) > 0){
                                    while($row = mysqli_fetch_assoc($result)){
                                        $row["start"] = date("g:i A", strtotime($row["start"]));
                                        ?>
                                            <tr data-date="<?=$row["resdate"];?>">
                                                <td><?=$row["facility"];?></td>
                                                <td><?=$row["end_time"]?></td>
                                                <td><?=$row["duration"];?></td>
                                                <td><?=$row["status"];?></td>
                                            </tr>
                                        <?php
                                    }
                                }else{
                                    ?>
                                        <tr>
                                            <td colspan="4">No reservation yet</td>
                                        </tr>
                                    <?php
                                }
                                }
                        ?>
                    </table>
                </div>
                <div class="res-btn">
                    <div class="btn" name="reserve">
                        <img src="assets/reserve.png" alt="">
                        <span>Reserve</span>
                    </div>
                </div>
            </div>
                
            <div class="right">
                <p id="day"></p>
                <p id="time"></p>

                <div class="vanilla-calendar">
                
                </div>
                <div class="button"><p>MRF e-wallet</p></div>
            </div>
</div>