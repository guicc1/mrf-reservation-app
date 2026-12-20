<div class="feedback">
    <div class="feedback-title">
        <span> FEEDBACK </span>
        <span></span>
    </div>

    <div class="feedback-cont">
        <div class="feed-table">
            <table>
                <tr>
                    <th>ID</th>
                    <th>Email</th>
                    <th>Facility</th>
                    <th>Rate</th>
                    <th>Action</th>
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

                            $feedback = $row["feedback"];

                            if($feedback === NULL || $feedback === ""){
                                $feedback = "No feedback has been submitted.";
                            }
                            ?>
                            <tr data-id="<?=$row["id"];?>">
                                <td><?=$row["id"];?></td>
                                <td><?=$row["email"];?></td>
                                <td><?=$row["facility"];?></td>
                                <td><?=$row["rate1"];?></td>
                                <td><span data-id="<?=$row["id"];?>">View</span></td>
                            </tr>
                            <div class="feed-details" data-id="<?=$row["id"];?>">
                                <div class="feed-info">
                                    <p>
                                        <span>
                                            Feedback
                                        </span>
                                    </p>
                                    <p>
                                        <span>
                                            <b>Email:</b> <?=$row["email"]?>
                                        </span>
                                        <span>
                                            <b>Facility:</b> <?=$row["facility"]?>
                                        </span>
                                    </p>
                                    <div class="responses">
                                        <div class="message"> 
                                            <?=$feedback?>
                                        </div>
                                    </div>
                                    <p>
                                        <span><i class="fa fa-star"></i> <?=$row["rate"]?></span>
                                    </p>
                                    <p>
                                        <i style="font-size: .6rem; color: darkgray;">Click outside the details box to exit view</i>
                                    </p>
                            </div>
                            <?php
                        }
                    }
                }

                ?>
            </table>
        </div>
    </div>
    
</div>

