<?php

if(isset($_POST["ewallet"])) {

    $target_dir = (dirname(__DIR__,1)) . "/setpartial/qr/";
    $imageFileType = strtolower(pathinfo($_FILES["qr"]["name"], PATHINFO_EXTENSION));
    $target_file = $target_dir . "qrcode." . $imageFileType;
    $dir = "qr/qrcode." . $imageFileType;
    $uploadOk = 1;

    if(isset($_POST["qr"])) {
        $check = getimagesize($_FILES["qr"]["tmp_name"]);
        if ($check !== false) {

            $uploadOk = 1;
        } else {
            echo 
                '
                    <script>
                        $( function(){
                            $("div.remind").fadeIn(1000);
                            $("div.remind span#message").html("File is not an image.");
                        });
                    </script> 
                ';
            $uploadOk = 0;
        }
    }

    $files = glob($target_dir . "*.{jpg, jpeg, png, gif}", GLOB_BRACE);

    if (count($files) > 0) {
        foreach ($files as $file) {
            if (is_file($file)) {
            unlink($file);
            }
        }
    }

    if ($_FILES["qr"]["size"] > 500000) {
        echo 
        '
            <script>
                $( function(){
                    $("div.remind").fadeIn(1000);
                    $("div.remind span#message").html("File is too large. Select atleast 500MB size of image.");
                });
            </script> 
        ';
    $uploadOk = 0;
    }

    if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
        
        echo 
                '
                    <script>
                        $( function(){
                            $("div.remind").fadeIn(1000);
                            $("div.remind span#message").html("Sorry, only JPG, JPEG, PNG & GIF files are allowed.");
                        });
                    </script> 
                ';
        $uploadOk = 0;
    }

    if ($uploadOk == 0) {
        echo 
                '
                    <script>
                        $( function(){
                            $("div.remind").fadeIn(1000);
                            $("div.remind span#message").html("Sorry, your file was not uploaded.");
                        });
                    </script> 
                ';
    } else {
        
        if (move_uploaded_file($_FILES["qr"]["tmp_name"], $target_file)) {

            echo 
                '
                    <script>
                        $( function(){
                            $("div.remind").fadeIn(1000);
                            $("div.remind span#message").html("File is successfully uploaded.");
                        });
                    </script> 
                ';
        } else {

            echo 
                '
                    <script>
                        $( function(){
                            $("div.remind").fadeIn(1000);
                            $("div.remind span#message").html("Sorry, there was an error uploading your file.");
                        });
                    </script> 
                ';
        }
    }


    $accname = $_POST["account"];
    $accnum = $_POST["acc-num"];
    $qrfile = "qr/qrcode." . $imageFileType;

    $update = "INSERT INTO `ewallet` (`id`,`acc_name`,`acc_num`, `qr_file`,`date_upd`) 
                VALUES ('1','$accname','$accnum', '$qrfile', NOW()) ON DUPLICATE KEY 
                UPDATE `acc_name` = VALUES(acc_name), `acc_num` = VALUES(acc_num), `qr_file` = VALUES(qr_file)";

    $result = mysqli_query($conn, $update);

    if($result){
        echo 
            '
                <script>
                    $( function(){
                        $("div.remind").fadeIn(1000);
                        $("div.remind span#message").html("E-wallet updated in database.");
                    });
                </script> 
            ';
    }else{

    }
}

if(isset($_POST["bball"])){

    $rate = $_POST["rate"];
    $grp = $_POST["grp"];
    $down = $_POST["down"];
    $perc = ($down / 100);
    $add = $_POST["add"];

    $insert = "UPDATE `facility` SET `rate`='$rate',`grp`='$grp',`down`='$perc',`dtext`='$down', `addt`='$add' WHERE `id`='1'";
    $result = mysqli_query($conn, $insert);

    if($result){
        echo 
            '
                <script>
                    $( function(){
                        $("div.remind").fadeIn(1000);
                        $("div.remind span#message").html("Facility requirements updated.");
                    });
                </script> 
            ';
    }
}

if(isset($_POST["gym"])){

    $rate = $_POST["grate"];
    $down = $_POST["gdown"];
    $perc = ($down / 100);

    $insert = "UPDATE `facility` SET `rate`='$rate',`down`='$perc', `dtext`='$down' WHERE `id`='2'";
    $result = mysqli_query($conn, $insert);

    if($result){
        echo 
            '
                <script>
                    $( function(){
                        $("div.remind").fadeIn(1000);
                        $("div.remind span#message").html("Facility requirements updated.");
                    });
                </script> 
            ';
    }
}

if(isset($_POST["set"])){

    $bball = $_POST["bball-cap"];
    $gym = $_POST["gym-cap"];

    if(isset($bball)){

        $updball = "UPDATE `facility` SET `max`='$bball' WHERE `id`='1'";

        mysqli_query($conn, $updball);

        $updgym = "UPDATE `facility` SET `max`='$gym' WHERE `id`='2'";

        mysqli_query($conn, $updgym);

        echo 
            '
                <script>
                    $( function(){
                        $("div.remind").fadeIn(1000);
                        $("div.remind span#message").html("Facility requirements updated.");
                    });
                </script> 
            ';
    }

    
}



?>