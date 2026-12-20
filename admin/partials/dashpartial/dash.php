<div class="dash">
    <div class="dash-title">
        <span> DASHBOARD </span>
        <span></span>
    </div>

    <div class="dash-cont">
        <div class="reserve">

            <div class="title">
                <span> Reservations (Ongoing) </span>
            </div>

            <div class="res-cont">
                <table>
                    <tr>
                        <th>Time</th>
                        <th>Type</th>
                        <th>Facility</th>
                    </tr>

                    <?php
                        date_default_timezone_set('Asia/Manila');

                        $today = date("Y-m-d");

                        $select = 
                        "SELECT
                        'Basketball Court' AS `facility`, 
                        CASE `type` 
                        WHEN 1 THEN 'Individual' 
                        ELSE 'Group' 
                        END AS `type`,
                        `start`
                        FROM `bball_res` 
                        WHERE `resdate` = '$today' AND `status` = 1
                        UNION
                        SELECT 
                        'Gymnasium' AS `facility`, 
                        'N/A' AS `type`,
                        `start`
                        FROM `gym_res`
                        WHERE `resdate` = '$today' AND `status` = 1";

                        $result = mysqli_query($conn, $select);

                        if(mysqli_num_rows($result) > 0){
                            while($row = mysqli_fetch_assoc($result)){

                            $time = date("g:i A", strtotime($row["start"]));
                            $type = $row["type"];
                            $facility = $row["facility"];
                            ?>
                            <tr data-id="<?=$id;?>" data-facility="<?=$facility;?>">
                                <td><?=$time;?></td>
                                <td><?=$type;?></td>
                                <td><?=$facility;?></td>
                            </tr>
                            <?php
                            };
                        }else{
                            ?>
                            <tr>
                                <td colspan="4"> No Reservation Yet </td>
                            </tr>
                            <?php
                        }
                    ?>

                </table>
            </div>
            
            <div class="link">
                <a href="../admin/reservation.php"> Go to Reservation </a>
            </div>
        </div>

        <div class="dash-feed">
            <div class="title">
                <div> Feedback </div>
                <div> (As of <span id="current-date"></span>)</div>
            </div>
            <div class="feedback-cont">
                <div class="feed-table">
                    <table>
                        <tr>
                            <th>ID</th>
                            <th>Email</th>
                            <th>Facility</th>
                            <th>Rate</th>
                        </tr>
                        <?php
                        $select = "SELECT *, 
                        CASE `rate`
                        WHEN 1 THEN 'Very Dissatisfied'
                        WHEN 2 THEN 'Dissatisfied'
                        WHEN 3 THEN 'Neutral'
                        WHEN 4 THEN 'Satisfied'
                        WHEN 5 THEN 'Very Satisfied'
                        END AS `rate1`
                        FROM `feedback`";

                        $result = mysqli_query($conn, $select);

                        if($result){
                            if(mysqli_num_rows($result) > 0){
                                while($row = mysqli_fetch_assoc($result)){

                                    ?>
                                    <tr data-id="<?=$row["id"];?>">
                                        <td><?=$row["id"];?></td>
                                        <td><?=$row["email"];?></td>
                                        <td><?=$row["facility"];?></td>
                                        <td><?=$row["rate1"];?></td>
                                    </tr>
                                    <?php
                                }
                            }else{
                                ?>
                                    <tr>
                                        <td colspan="4"> No feedback today </td>
                                    </tr>
                                <?php
                            }
                        }

                        ?>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>

    const today = new Date();

    const options = { year: 'numeric', month: 'long', day: 'numeric' };
    const formattedDate = today.toLocaleDateString('en-US', options);

    document.getElementById('current-date').textContent = formattedDate;
    
</script>
