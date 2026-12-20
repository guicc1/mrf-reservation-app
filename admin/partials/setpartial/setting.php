<script src="https://cdn.tiny.cloud/1/sxdhd1ywlqlogeq3hq9lk80t7dlzttxxfkjk2t2a61icwsp8/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script>

<!-- Place the following <script> and <textarea> tags your HTML's <body> -->
<script>
  tinymce.init({
    selector: 'textarea',
    plugins: 'textcolor lists',
    toolbar: 'blocks fontsize | bold italic underline | link | align | numlist indent outdent | forecolor',
    menubar: false,
    branding: false,
    statusbar: false,
  });
</script>

<?php
    include_once("set.php");
?>

<div class="setting">
    <div class="setting-title">
        <span> SETTINGS </span>
        <span></span>
    </div>
    <div class="set-facility">
        <div class="set-contain">
            <div class="recipient">
                <span> E-wallet Information </span>
                <div class="rec-info">

                    <?php
                        $select = "SELECT * FROM `ewallet`";
                        $result = mysqli_query($conn, $select);

                        if($result){
                            if(mysqli_num_rows($result) > 0){
                                $row = mysqli_fetch_assoc($result);
                                $name = $row["acc_name"];
                                $num = $row["acc_num"];
                                $text = "Update";
                            }else{
                                $name = "";
                                $num = "";
                                $text = "Upload";
                            }
                        }
                    ?>

                    <span style="display: block; font-size: .6rem; color: black; background-color: transparent; font-weight: bold;"><i> "Note: Image type must be JPG or PNG <br> to avoid errors on displaying the QR Code" </i></span>

                    <form action="#" method="post" enctype="multipart/form-data">
                    <p>
                        Account Name: <input type="text" name="account" id="account" value="<?php echo $name?>">
                    </p>
                    <p>
                        Account Number: <input type="text" name="acc-num" id="acc-num" maxlength="11" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" value="<?php echo $num?>">
                    </p>
                    <p>
                        Upload QR: <input type="file" name="qr" id="qr" accept="image/*" value="">
                    </p>
                    <p>
                        <input type="submit" value="<?php echo $text;?>" name="ewallet">
                    </p>
                    </form>
                </div>
            </div>

            <div class="set-cap">
                <span> Capacity </span>

                <?php
                    $bball = "SELECT `max` FROM `facility` where `id`='1'";
                    $ballres = mysqli_query($conn, $bball);

                    if($ballres){
                        if(mysqli_num_rows($ballres) > 0){
                            $ball = mysqli_fetch_assoc($ballres);
                            $bmax = $ball["max"];
                        }else{
                            $bmax = 0;
                        }
                    }

                    $gym = "SELECT `max` FROM `facility` where `id`='2'";
                    $gymres = mysqli_query($conn, $gym);

                    if($gymres){
                        if(mysqli_num_rows($gymres) > 0){
                            $gyms = mysqli_fetch_assoc($gymres);
                            $gmax = $gyms["max"];
                        }else{
                            $gmax = 0;
                        }
                    }
                ?>

                <form action="#" method="post">
                    <p>
                        <span>
                            Basketball Court: 
                            <input type="text" name="bball-cap" id="ind-cap" maxlength="2" onkeypress="return (event.charCode !=8 && event.charCode == 0 || (event.charCode >= 48 && event.charCode <= 57))" value="<?php echo $bmax; ?>">
                        </span>
                    </p>
                    <p>
                        <span>
                            Gymnasium: 
                            <input type="text" name="gym-cap" id="gym-cap" maxlength="2" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" value="<?php echo $gmax; ?>">
                        </span>
                    </p>
                    <p>
                        <input type="submit" value="Set" name="set" id="set"/>
                    </p>
                </form>
            </div>
        </div>

        <div class="set-rate">
            <span> Rate </span>
            <div class="containters">
                <div class="bball-rate">
                <?php
                    $select = "SELECT * FROM `facility` WHERE `id`='1'";
                    $result = mysqli_query($conn, $select);

                    if($result){
                        if(mysqli_num_rows($result) > 0){
                            $row = mysqli_fetch_assoc($result);
                            $rate = $row["rate"];
                            $grp = $row["grp"];
                            $add = $row["addt"];
                            $down = $row["dtext"];
                        }else{
                            $rate = 0;
                            $grp = 0;
                            $add = 0;
                            $down = 0;
                        }
                    }
                ?>

                    <form action="" method="post">
                        <p>
                            <span>
                                Basketball Court
                            </span>
                        </p>
                        <p>
                            <span>
                                Individual: <input type="text" name="rate" id="walkin" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" maxlength="3" value="<?php echo $rate;?>">
                            </span>
                        </p>
                        <p>
                            <span>
                                Group: <input type="text" name="grp" id="reserve" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" maxlength="4" value="<?php echo $grp;?>">
                            </span>
                        </p>
                        <p>
                            <span>
                                Additional Player: <input type="text" name="add" id="add" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" maxlength="3" value="<?php echo $add;?>">
                            </span>
                        </p>
                        <!-- <p>
                            <span>
                                Downpayment: <input type="text" name="down" id="add" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" maxlength="3" value="<?php echo $down;?>"> %
                            </span>
                        </p> -->
                        <p>
                            <span>
                                <input type="submit" name="bball" value="Confirm" id="confirm">
                            </span>
                        </p>
                    </form>
                </div>
                <div class="bball-rate">

                <?php
                    $select = "SELECT * FROM `facility` WHERE `id`='2'";
                    $result = mysqli_query($conn, $select);

                    if($result){
                        if(mysqli_num_rows($result) > 0){
                            $row = mysqli_fetch_assoc($result);
                            $rate = $row["rate"];
                            $down = $row["dtext"];
                        }else{
                            $rate = 0;
                            $down = 0;
                        }
                    }
                ?>
                    <form action="#" method="post">
                        <p>
                            <span>
                                Gymnasium
                            </span>
                        </p>
                        <p>
                            <span>
                                Walk-in: <input type="text" name="grate" id="walkin" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" maxlength="3" value="<?php echo $rate;?>">
                            </span>
                        </p>
                        <!-- <p>
                            <span>
                                Downpayment: <input type="text" name="gdown" id="add" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" maxlength="3" value="<?php echo $down;?>"> %
                            </span>
                        </p> -->
                        <p>
                            <span>
                                <input type="submit" name="gym" value="Confirm" id="confirm">
                            </span>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php
        if(isset($_POST["announce"])){
            $ann = mysqli_real_escape_string($conn, $_POST["ann"]);

            $announce = "INSERT INTO `extras` (`id`,`text`, `date_posted`) 
            VALUES ('1','$ann', CURDATE()) ON DUPLICATE KEY 
            UPDATE `text` = VALUES(`text`), `date_posted` = VALUES(`date_posted`)";

            $result = mysqli_query($conn, $announce);

            if($result){
                echo 
                '
                    <script>
                        $( function(){
                            $("div.remind").fadeIn(1000);
                            $("div.remind span#message").html("Announcement has been posted.");
                        });

                    window.history.replaceState( null, null, window.location.href );
                    
                    </script> 
                ';

            }
        }

        if(isset($_POST["rules"])){
            $ann = mysqli_real_escape_string($conn, $_POST["rul"]);

            $announce = "INSERT INTO `extras` (`id`,`text`, `date_posted`) 
            VALUES ('2','$ann', CURDATE()) ON DUPLICATE KEY 
            UPDATE `text` = VALUES(`text`), `date_posted` = VALUES(`date_posted`)";

            $result = mysqli_query($conn, $announce);

            if($result){
                echo 
                '
                    <script>
                        $( function(){
                            $("div.remind").fadeIn(1000);
                            $("div.remind span#message").html("Rules has been posted.");
                        });

                    window.history.replaceState( null, null, window.location.href );
                    
                    </script> 
                ';

            }
        }


        $post = "SELECT * FROM `extras` WHERE `id`='1'";
        $postres = mysqli_query($conn, $post);

        if($postres){
            if(mysqli_num_rows($postres) > 0){
                while($post1 = mysqli_fetch_assoc($postres)){
                    $posted = $post1["text"];
                }
            }else{
                    $posted = "";
            }
            
        }

        $post = "SELECT * FROM `extras` WHERE `id`='2'";
        $postres = mysqli_query($conn, $post);

        if($postres){
            if(mysqli_num_rows($postres) > 0){
                while($post1 = mysqli_fetch_assoc($postres)){
                    $rules = $post1["text"];
                }
            }else{
                    $rules = "";
            }
            
        }
    ?>

    <div class="announcement" id="announcement">
        <form action="#announcement" method="post">
            <p>
                <span>Dashboard Announcement</span>
                <i style="font-size: .8rem"> Note: use Shift + Enter for nextline</i>
            </p>
            <p>
                <textarea name="ann" id="announce" cols="30" rows="10"><?=$posted?></textarea>
            </p>
            <p>
                <input type="submit" value="Post" name="announce" id="post">
            </p>
        </form>
    </div>

    <div class="announcement" id="announcement1">
        <form action="#announcement1" method="post">
            <p>
                <span>Dashboard Rules</span>
                <i style="font-size: .8rem"> Note: use Shift + Enter for nextline</i>
            </p>
            <p>
                <textarea name="rul" id="announce" cols="30" rows="10"><?=$rules?></textarea>
            </p>
            <p>
                <input type="submit" value="Post" name="rules" id="post">
            </p>
        </form>
    </div>
</div>

<?php
         

    

?>