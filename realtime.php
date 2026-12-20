<?php
date_default_timezone_set('Asia/Manila');
include "conn.php";

    
                        $user = $_SESSION["log"];

                        $fetch = "SELECT * FROM `help` WHERE `from`='$user' || `to`='$user'";
                        $result = mysqli_query($conn, $fetch);

                        if($result){
                            if(mysqli_num_rows($result) > 0){
                                $lastDate = null; 

                                while ($row = mysqli_fetch_assoc($result)) {

                                    $date_upd = strtotime($row["date_upd"]);
                                    $currentDate = strtotime(date("Y-m-d"));
                                    $daysDifference = abs(($currentDate - strtotime(date("Y-m-d", $date_upd))) / (60 * 60 * 24));
                        
                                    if (date("Y-m-d", $date_upd) === date("Y-m-d")) {
                                        $date = date("h:i A", $date_upd);
                                    } elseif ($daysDifference <= 5 && date("m", $date_upd) === date("m") && date("Y", $date_upd) === date("Y")) {
                                        $date = date("D \\a\\t h:i A", $date_upd);
                                    } elseif (date("Y", $date_upd) === date("Y")) {
                                        $date = date("M d \\a\\t h:i A", $date_upd);
                                    } else {
                                        $date = date("M d, Y \\a\\t h:i A", $date_upd);
                                    }
                        
                                    if ($date !== $lastDate) {
                                        echo "<span id='timedis'>$date</span>";
                                    }
                        
                                    $lastDate = $date;

                                    ?>
                                    <div class="message" data-id="<?=$row["unique-id"]?>">
                                        <?php
                                            if($row["from"] !== "admin"){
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
                            }else{
                                ?>
                                    <span style="width: 100%; display: block; font-size: .8rem; text-align: center;"> - Start a conversation with the administrator! - </span>
                                <?php
                            }
                        }
                    ?>