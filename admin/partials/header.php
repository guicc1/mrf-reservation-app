<link rel="stylesheet" href="./resource/fonts/fonts.css" />
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="./resource/jquery/jquery.js"></script>

<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

<!-- Core Stylesheet -->
<link rel="stylesheet" href="./resource/package/build/vanilla-calendar.min.css" />
<!-- Themes -->
<!-- <link rel="stylesheet" href="./resource/package/build/themes/dark.min.css" />
<link rel="stylesheet" href="./resource/package/build/themes/light.min.css" /> -->
<!-- JavaScript -->
<script src="./resource/package/build/vanilla-calendar.min.js"></script>

<link href="./resource/style.css" rel="stylesheet"/>
<script src="./resource/script.js"></script>

<link href="./resource/dashboard/dash.css" rel="stylesheet"/>
<script src="./resource/dashboard/dash.js"></script>

<link href="./resource/reservation/reservation.css" rel="stylesheet"/>
<script src="./resource/reservation/reservation.js"></script>

<link href="./resource/reservation/form.css" rel="stylesheet"/>
<script src="./resource/reservation/form.js"></script>

<link href="./resource/settings/settings.css" rel="stylesheet"/>
<script src="./resource/settings/settings.js"></script>

<link href="./resource/accounts/accounts.css" rel="stylesheet"/>
<script src="./resource/accounts/accounts.js"></script>

<link href="./resource/feedback/feedback.css" rel="stylesheet"/>
<script src="./resource/feedback/feedback.js"></script>

<link href="./resource/help/help.css" rel="stylesheet"/>
<script src="./resource/help/help.js"></script>

<link rel="manifest" href="../manifest.json">
<!-- <link rel="manifest" href="../manifest.webmanifest"> -->

<link rel="apple-touch-icon" href="../icons/apple-icon-180.png">

<link href="./resource/others/remind.css" rel="stylesheet"/>
<script src="./resource/others/remind.js"></script>

<link rel="icon" type="image/x-icon" href="./assets/logo.png"/>

<?php 
    include("../conn.php");

    $sUser = "superadmin";

    if(isset($_SESSION["log"])){

        if($_SESSION["log"] === $sUser){
            clearstatcache();
        }else{

        $user = $_SESSION["log"];
        $select = "SELECT * FROM `accounts` WHERE `username`='$user' OR `email`='$user'";
        $result = mysqli_query($conn, $select);

        if(mysqli_num_rows($result) > 0){
            $row = mysqli_fetch_assoc($result);

            if($row["status"] == "4"){
                session_unset();
                session_destroy();
                header("Location: ../loginreg/login.php?disabled=true");
                exit;

                clearstatcache();
            }else{
                clearstatcache();
            }
        }else{
            unset($_SESSION["log"]);
            header("Location: ../loginreg/logout.php");
            exit;

            clearstatcache();
        }
    }
}
    
?>

<div class="remind">
    <div class="remind-tab">
        <span id="message"> Message here </span>
    </div>
</div>