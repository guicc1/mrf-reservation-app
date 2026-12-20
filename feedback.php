<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FRS - Feedback</title>
    
    <?php 
        include "./partials/header.php";
    ?>

</head>

<body loading="lazy">

    <div class="title">
        <h6 id="title">Facility Reservation System - Anonymized Demo</h6>
    </div>

    <?php 
        if(isset($_SESSION["log"]) && isset($_SESSION["type"])){

            if($_SESSION["log"] == "" || $_SESSION["log"] == NULL){
                header("Location: ../loginreg/login.php?login=false");
                exit;
            }else if(($_SESSION["log"] !== "" || $_SESSION["log"] !== NULL) && $_SESSION["type"] === "2"){

        include "./partials/nav.php";

        $_SESSION["loaded"] = true;
    ?>

    <script>
        $(function() {
            $("li #navs-btn").removeClass("active");
            $(".feed #navs-btn").removeClass("underline");
            $(".feed #navs-btn").addClass("active");
            $("li.guest").css({"display" : "none"});
        });
    </script>

    <div class="feedback" id="feed">
        <?php include "./partials/feedpartials/feed.php";?>
    </div>
<?php
    }else{
        header("Location: ../admin/dashboard.php");
        exit;
    }
}else{
    header("Location: ../loginreg/logout.php");
    exit;
}

?>
</body>

</html>