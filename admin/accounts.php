<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ADMIN - Accounts</title>
    
    <?php
        include "./partials/header.php";
    ?>

</head>

<body loading="lazy">

    <?php 
    if(isset($_SESSION["log"]) && isset($_SESSION["type"])){
        if($_SESSION["log"] == "" || $_SESSION["log"] == NULL){
            header("Location: ../loginreg/login.php?login=false");
            exit;
        }else if(($_SESSION["log"] !== "" || $_SESSION["log"] !== NULL) && $_SESSION["type"] === "1"){
    
        include "./partials/nav.php";
    ?>

    <script>
        $(function() {
            $("ul a").removeClass("active");
            $(".acc").addClass("active");
        });
    </script>

    <div class="accounts conts">
        <?php 
            include "partials/accpartial/account.php";
        ?>
    </div>
    <?php
        }else{
            header("Location: ../index.php");
            exit;
        }
}else{
    header("Location: ../loginreg/login.php");
    exit;
}

?>
</body>

</html>