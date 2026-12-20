<?php
    include_once("../conn.php");

    if(isset($_SESSION["accept"]) && isset($_SESSION["permid"])){
        if($_SESSION["accept"] === false){

            $delete = "DELETE FROM `accounts` WHERE `username`='".$_SESSION["log"]."'";
            $result = mysqli_query($conn, $delete);

            session_unset();
            session_destroy();

            header("Location: login.php");
            exit;
        }
    }else{

        setcookie("token", $_SESSION["token"], time() + (30 * 24 * 60 * 60), "/");

        $ad = $_SESSION["log"];

        $selAdmin = "SELECT * FROM `accounts` WHERE `username` = '$ad' OR `email` = '$ad'";
    
        $admin = mysqli_query($conn, $selAdmin);
    
        if($admin){
    
            $row = mysqli_fetch_assoc($admin);
            $id = $row["id"];
    
            $update = "UPDATE `accounts` SET `status`='2', `code` = NULL WHERE `id`='$id'";
            $result = mysqli_query($conn, $update);
    
            if($result){
                session_unset();
                session_destroy();

                if(isset($_GET["error"])){
                    if($_GET["error"] === "true"){
                        header("Location: login.php?admin=false");
                        exit;
                    }
                }else{
                    header("Location: login.php");
                    exit;
                }
            }
            
        }else{
            session_unset();
            session_destroy();
    
            if(isset($_GET["error"])){
                if($_GET["error"] === "true"){
                    header("Location: login.php?admin=false");
                    exit;
                }
            }else{
                header("Location: login.php");
                exit;
            }
        }
    
        clearstatcache();
    }
?>