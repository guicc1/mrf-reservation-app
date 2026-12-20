<?php
if(isset($_POST["selected"])){
    header("Location: ../../tracker.php?type=" . $_POST['selected']);
}
?>