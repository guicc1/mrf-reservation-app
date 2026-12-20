<!-- <link href="resource/help/help.css" rel="stylesheet"/>
<script src="resource/help/help.js"></script> -->

<?php

        date_default_timezone_set('Asia/Manila');

        $today = date("Y-m-d H:i:s");
        
    include "../conn.php";
    $uniq = $_GET["id"];

    $fetch = "SELECT * FROM `help` WHERE `unique-id`='$uniq'";
    $result = mysqli_query($conn, $fetch);
    
    if ($result) {
        if (mysqli_num_rows($result) > 0) {
            $lastDate = null; // Initialize a variable to hold the last date
    
            while ($row = mysqli_fetch_assoc($result)) {
                $date_upd = strtotime($row["date_upd"]);
                $currentDate = strtotime(date("Y-m-d"));
                $daysDifference = abs(($currentDate - strtotime(date("Y-m-d", $date_upd))) / (60 * 60 * 24));
    
                // Determine the formatted date based on conditions
                if (date("Y-m-d", $date_upd) === date("Y-m-d")) {
                    $date = date("h:i A", $date_upd);
                } elseif ($daysDifference <= 5 && date("m", $date_upd) === date("m") && date("Y", $date_upd) === date("Y")) {
                    $date = date("D \\a\\t h:i A", $date_upd);
                } elseif (date("Y", $date_upd) === date("Y")) {
                    $date = date("M d \\a\\t h:i A", $date_upd);
                } else {
                    $date = date("M d, Y \\a\\t h:i A", $date_upd);
                }
    
                // Display the date only if it's different from the last date
                if ($date !== $lastDate) {
                    echo "<span id='timedis'>$date</span>";
                }
    
                // Update the lastDate to the current date for the next iteration
                $lastDate = $date;

                ?>

                <div class="message" data-id="<?=$row["unique-id"]?>">
                    <?php
                        if($row["from"] === "admin"){
                            ?>
                                <span id="you">
                                    <?=$row["chat"]?>
                                </span>
                            <?php
                        }else{
                            ?>
                                <span id="them">
                                    <?=$row["chat"]?>
                                </span>
                            <?php
                        }
                    ?>
                </div>
                <?php
            }
        }
    }
?>