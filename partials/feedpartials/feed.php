<form id="feedback" method="post">
<div class="feed-cont">

<?php
    if(isset($_GET["facility"]) && isset($_GET["id"])){

        if(($_GET["facility"] !== "" && $_GET["id"] !== "")
        && $_GET["facility"] !== NULL && $_GET["id"] !== NULL){

            $select = 
            "SELECT *,
            CASE `rate`
            WHEN 1 THEN 'Very Dissatisfied'
            WHEN 2 THEN 'Dissatisfied'
            WHEN 3 THEN 'Neutral'
            WHEN 4 THEN 'Satisfied'
            WHEN 5 THEN 'Very Satisfied'
            END AS `rate`
            FROM `feedback`
            WHERE `id` = '".$_GET["id"]."' AND `facility` = '".$_GET["facility"]."' AND `email` = '". $_SESSION["email"] ."'";
            $result = mysqli_query($conn, $select);
            if($result){
                if(mysqli_num_rows($result) > 0){
                    $row = mysqli_fetch_assoc($result);
                    $id = $row["id"];
                    $facility = $row["facility"];
                    $email = $row["email"];
                    $rate = $row["rate"];
                    $feedback = $row["feedback"];
    
                    if($feedback === NULL || $feedback === ""){
                        $feedback = "No feedback has been submitted.";
                    }
    
                    ?>
                        <div class="feedbacks">
                        
                            <div class="caption">
                                <table>
                                    <tr>
                                        <td><span>Rating:</span> <?=$rate?></td>
                                    </tr>
                                    <tr>
                                        <td><span>Facility: </span> <?=$facility?></td>
                                    </tr>
                                    <tr>
                                        <td><span>Email: </span> <?=$email?></td>
                                    </tr>
                                    <tr>
                                        <td><span>ID:</span> <?=$id?></td>
                                    </tr>
                                </table>
                            </div>
                            <div class="content">
                                <div class="replies">
                                    <div class="you">
                                        <span id="message">
                                            "<?=$feedback?>"
                                        </span>
                                    </div>
                                    <br>
                                </div>
                            </div>
                        </div>
                    
                    <?php
                }else{
                    ?>
                        <div class="feed-rem">
                            <p>
                                If you have any suggestions or feedback, send them here!
                            </p>
                        </div> 

                        <div class="feed-form">
                            <div class="feed-facility">
                                <span> Facility: </span> &nbsp; <?= $_GET["facility"]?>
                            </div>

                            <div class="email">
                                <p><span>Email: </span> <?=$_SESSION["email"];?> </p>
                            </div>

                            <div class="rating">
                                <span> Rate: </span>
                                <span class="fa fa-star"></span>
                                <span class="fa fa-star"></span>
                                <span class="fa fa-star"></span>
                                <span class="fa fa-star"></span>
                                <span class="fa fa-star"></span>
                                <input type="hidden" id="rate" name="rate"/>
                            </div>

                            <div class="feed-content">
                                <textarea name="feedback" id="feedback" cols="50" rows="10" required></textarea>
                            </div>

                            <div class="send">
                                <span>Done</span>
                            </div>
                        </div>

                    <?php
                }
            }else{
                ?>
                    <script>
                        $( function(){
                            $("div.remind").fadeIn(1000);
                            $("div.remind span#message").html("Error has occured. Redirecting you back...");

                            setTimeout(() => {
                                window.location.href = "../tracker.php";
                            }, 1000);
                        });
                    </script>
                <?php
            }
        }else{
            ?>
                <script>
                    $( function(){
                        $("div.remind").fadeIn(1000);
                        $("div.remind span#message").html("Error has occured. Redirecting you back...");

                        setTimeout(() => {
                            window.location.href = "../tracker.php";
                        }, 1000);
                    });
                </script>
            <?php
        }
    }else{
        ?>
            <script>
                $( function(){
                    $("div.remind").fadeIn(1000);
                    $("div.remind span#message").html("Error has occured. Redirecting you back...");

                    setTimeout(() => {
                        window.location.href = "../tracker.php";
                    }, 1000);
                });
            </script>
        <?php
    }
?>
</div>
</form>

<?php
    if(isset($_POST["rate"])){
        if(($_GET["facility"] !== NULL || $_GET["facility"] !== "") &&
            ($_GET["id"] !== NULL || $_GET["facility"] !== "")){

                $id = $_GET["id"];
                $facility = $_GET["facility"];
                $email = $_SESSION["email"];
                $rate = $_POST["rate"];
                $feedback = $_POST["feedback"];

                try{

                    $insert = "INSERT INTO `feedback` (`id`, `facility`, `email`, `rate`, `feedback`)
                    VALUES ('$id', '$facility', '$email', '$rate', '$feedback')";

                    $result = mysqli_query($conn, $insert);

                    if($result){
                        echo 
                            '
                                <script>
                                    $( function(){
                                        $("div.remind").fadeIn(1000);
                                        $("div.remind span#message").html("Feedback has been submitted. Thank you!");

                                        setTimeout( function(){
                                            location.reload();
                                        }, 1500);
                                    });
                                </script>
                            ';
                    }else{
                        echo 
                            '
                                <script>
                                    $( function(){
                                        $("div.remind").fadeIn(1000);
                                        $("div.remind span#message").html("An error has occured. Contact your administrator.");

                                        setTimeout( function(){
                                            window.location.href = "tracker.php";
                                        }, 1500);
                                    });
                                </script>
                            ';
                    }

                }catch(Exception $e){
                    echo 
                    '
                        <script>
                            $( function(){
                                $("div.remind").fadeIn(1000);
                                $("div.remind span#message").html("A feedback for this transaction has been submitted already.");
                            });
                        </script>
                    ';
                }
        }
    }
?>