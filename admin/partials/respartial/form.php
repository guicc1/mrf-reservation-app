<div class="form" id="form">

    <h3 class="title">
        COMPLETE YOUR RESERVATION
    </h3>

    <div class="sdate">
        <span style="color: #CC3a40;">Selected Date: </span>
        <span> </span>
    </div>

    <?php
    date_default_timezone_set('Asia/Manila');

    include_once("../emailer/emails.php");

        if(isset($_GET["facility"])){
            if($_GET["facility"] === "basketball"){

                $select = "SELECT * FROM `facility` WHERE `id`='1'";
                $result = mysqli_query($conn, $select);

                if($result){
                    $row = mysqli_fetch_assoc($result);
                    $rate = $row["rate"];
                    $grp = $row["grp"];
                    $addt = $row["addt"];
                    $cap = $row["max"];

                    echo
                    '
                        <script>
                            $( function(){
                                var facility = $("select#facility");
                                var ballsec = $("tbody.bball");
                                var grp = $("tbody.grp");
                                var borrow = $("tr.fcontrols");


                                $("option:eq(1)", facility).attr("selected", "selected");
                                grp.css("display", "none");
                                // ballsec.css("display", "none");
                                borrow.css("display", "table-row");
                            });
                        </script>

                        <style>
                            .form{
                                display: block;
                            }

                            .res-cont{
                                display: none !important;
                            }
                        </style>
                    ';
                }
            }else if($_GET["facility"] === "gym"){
                $select = "SELECT * FROM `facility` WHERE `id`='2'";
                $result = mysqli_query($conn, $select);

                if($result){
                    $row = mysqli_fetch_assoc($result);
                    $rate = $row["rate"];

                    echo
                    '
                        <script>
                            $( function(){
                                var facility = $("select#facility");
                                var ballsec = $("tbody.bball");
                                var grp = $("tbody.grp");
                                var gym = $("tbody.gym");
                                var borrow = $("tr.fcontrols:not(tr.gym)");


                                $("option:eq(2)", facility).attr("selected", "selected");
                                grp.css("display", "none");
                                gym.css("display", "table-row-group");
                                ballsec.css("display", "none");
                                borrow.css("display", "none");
                            });
                        </script>

                        <style>
                            .form{
                                display: block;
                            }

                            .res-cont{
                                display: none !important;
                            }
                        </style>
                    ';
                }
            }else{
                $select = "SELECT * FROM `facility` WHERE `id`='1'";
                $result = mysqli_query($conn, $select);

                if($result){
                    $row = mysqli_fetch_assoc($result);
                    $rate = $row["rate"];
                    $grp = $row["grp"];
                    $addt = $row["addt"];
                    $cap = $row["max"];

                    echo
                    '
                        <script>
                            $( function(){
                                var facility = $("select#facility");
                                var ballsec = $("tbody.bball");
                                var grp = $("tbody.grp");
                                var borrow = $("tr.fcontrols");


                                $("option:eq(1)", facility).attr("selected", "selected");
                                grp.css("display", "none");
                                // ballsec.css("display", "none");
                                borrow.css("display", "table-row");
                            });
                        </script>

                        <style>
                            .form{
                                display: block;
                            }

                            .res-cont{
                                display: none !important;
                            }
                        </style>
                    ';
                }
            }

            if((isset($_GET["date"]) && (isset($_GET["date1"])))){
                if(($_GET["date"] !== NULL || $_GET["date"] === "")
                && $_GET["date1"] !== NULL || $_GET["date1"] === ""){
                    
                    echo
                    '
                        <script>
                            $( function(){
                                var seldate = $("input#seldate");

                                $(".res-form .form .sdate span:last-child").text("'.$_GET["date1"].'");

                                seldate.val("'.$_GET["date"].'");
                            });
                        </script>
                    ';
                }
            }

        }else{
            $select = "SELECT * FROM `facility` WHERE `id`='1'";
                $result = mysqli_query($conn, $select);

                if($result){
                    if(mysqli_num_rows($result) > 0){
                        $row = mysqli_fetch_assoc($result);
                        $rate = $row["rate"];
                        $grp = $row["grp"];
                        $addt = $row["addt"];
                        $cap = $row["max"];

                        echo
                        '
                            <script>
                                $( function(){
                                    var facility = $("select#facility");
                                    var ballsec = $("tbody.bball");
                                    var grp = $("tbody.grp");
                                    var borrow = $("tr.fcontrols");


                                    $("option:eq(1)", facility).attr("selected", "selected");
                                    grp.css("display", "none");
                                    // ballsec.css("display", "none");
                                    borrow.css("display", "table-row");
                                });
                            </script>

                            <style>
                                // .form{
                                //     display: block;
                                // }

                                // .res-cont{
                                //     display: none !important;
                                // }
                            </style>
                        ';
                    }else{
                        echo
                        '
                            <script>
                                $( function(){
                                    $("div.remind").fadeIn(1000);
                                    $("div.remind span#message").html("Rates are not set yet. Please contact your administrator.");
                                });
                            </script> 
                        ';
                    }
                }
        }
    ?>

   
    <div class="form-cont">
        <form method="post" id="form">
        <input type="hidden" name="restype" id="restype" value="1">
        <!-- <br> -->
        <input type="hidden" name="borrow" id="borrow" value="2">
        <!-- <br> -->
        <input type="hidden" name="ind" id="ind" value="<?php echo $rate;?>">
        <!-- <br> -->
        <input type="hidden" name="mtd" id="mtd" value="1">
        <!-- <br> -->
        <input type="hidden" name="tfee" id="tfee" value="20">
        <!-- <br> -->
        <input type="hidden" name="addt" id="addt" value="<?php echo $addt;?>">
        <!-- <br> -->
        <input type="hidden" name="grp" id="grp" value="<?php echo $grp;?>">
        <!-- <br> -->
        <input type="hidden" name="vfee" id="vfee" value="20">
        <!-- <br> -->
        <input type="hidden" name="cap" id="cap" value="<?php echo $cap;?>">
        <!-- <br> -->
        <input type="hidden" name="resfee" id="rfee">
        <!-- <br> -->
        <input type="hidden" name="viewfee" id="viewfee">
        <!-- <br> -->
        <input type="hidden" name="seldate" id="seldate">
        <!-- <br> -->
            <p class="ftitle">
                Reservation Information
            </p>
            <table>
                <tr>
                    <td>
                        <label for="facility"> Facility: </label>
                        <select name="facility" id="facility" required>
                            <option value="">Select Facility</option>
                            <option value="1">Basketball</option>
                            <option value="2">Gymnasium</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>
                        <span>Customer Name: </span>
                        <input type="text" name="cust" id="name" placeholder="e.g. Juan Dela Cruz" required>
                    </td>
                </tr>
                <tr>
                    <td>
                        <span>Email:</span>
                        <input type="email" name="email" id="email" placeholder="example@gmail.com" required>
                    </td>
                </tr>
                <tbody class="bball">

                    <tr class="fopt">
                        <td class="ftype">
                            <span style="color: #cc3a40"> Reservation Type: </span> 
                            <span id="tag">Individual</span> 
                            <img src="./assets/switch.png" alt="i">
                        </td> 
                    </tr>
                </tbody>

                    <tbody class="grp bball">
                        <tr class="fopt">
                            <td class="fcap" id="left">
                                <span style="color: #cc3a40; margin-right: .5rem;"> Capacity: </span> 
                                <strong><?php echo $cap;?> Players</strong>
                            </td>
                        </tr>
                        <tr class="fcontrols">
                            <td class="fcap" id="left">
                                <div style="color: #cc3a40;">
                                    No. of Players:
                                </div>
                                
                                <div class="minus occs">
                                    <img src="assets/minus.png" alt="">
                                </div>

                                <input type="number " name="players" value="1" id="capacity" class="occs" readonly="readonly"/>

                                <div class="plus occs">
                                    <img src="assets/plus.png" alt="">
                                </div>
                            </td>
                        </tr>

                        <tr class="fcontrols">
                            <td class="fcap" id="left">
                                <div style="color: #cc3a40;">
                                    No. of Viewers:
                                </div>
                                
                                <div class="minus views">
                                    <img src="assets/minus.png" alt="">
                                </div>

                                <input type="number" name="views" value="0" class="views" id="capacity" readonly="readonly"/>

                                <div class="plus views">
                                    <img src="assets/plus.png" alt="">
                                </div>
                            </td>
                        </tr>
                    </tbody>
                        <tr class="fcontrols gym">
                            <td class="fcustom" id="left">
                                <div style="color: #cc3a40">
                                    Hour Duration:
                                </div>

                                <input type="number" name="hour" class="hour" value="1" id="custom" readonly="readonly"/>
                                <input type="number" name="mins" class="minutes" value="0" id="custom" readonly="readonly"/>

                                <div class="down">
                                    <img src="assets/arrow.png" alt="">
                                </div>
                                
                                <div class="up">
                                    <img src="assets/arrow.png" alt="">
                                </div>
                            </td>
                        </tr>
                        <tr class="fcontrols gym">
                            <td class="fcustom" id="left">
                                <div style="color: #cc3a40">
                                    Start Time:
                                </div>
                                <input type="time" name="start" id="start" value="<?=date("H:i")?>" required>
                            </td>
                        </tr>

                <tbody class="bball">
                    <tr class="fcontrols">
                        <td class="fball" id="left">
                            <div style="color: #cc3a40">
                                Borrow Ball:
                            </div>

                            <div class="toggle">
                                <div class="off">
                                </div>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>

            <div class="fcontrols">
                <div class="payment" id="left">
                    <div class="pay cash">
                        <img src="assets/money.png" alt="">
                        <span>Cash</span>
                        <a href="#" id="pay-change"> change </a>
                    </div>
                </div>

                <div class="fees">
                    <div class="content">
                        <p style="color: #CC3A40">
                            Fees:
                        </p>
                        <p id="rfee">
                            <span>0</span> (Reservation)
                        </p>
                        <p id="vfee">
                            +<span>0</span> (Viewer Fee)
                        </p>
                        <p id="tfee">
                            +<span>20</span> (Transfer Fee)
                        </p>
                        <p id="total">
                            <span style="color: #CC3A40;"> Total: </span>
                            <span style="font-size: 1.6rem; font-weight: bold;">₱<span id="tot-fee">0</span></span>
                        </p>
                    </div>
                </div>
            </div>
            <div class="frm-btn">
                <input id="confirm" type="submit" name="confirm" value="Confirm">
                <div id="cancel">
                    <p>Cancel</p>
                </div>
            </div>
        </form>
    </div>
    
</div>

 <?php
    if(isset($_POST["confirm"])){

        $cust = $_POST["cust"];
        $em = $_POST["email"];

        $player = $_POST["players"];
        $viewer = $_POST["views"];

        $borrow = $_POST["borrow"];
        $method = $_POST["mtd"];

        $resdate = $_POST["seldate"];
        $today = date("Y-m-d");
        $time = date("H:i:s");

        $start = $_POST["start"];
        $duration = $_POST["hour"];

        if($resdate === $today){
            $resdate = $today;
            $stat = 5;

        }else{
            $resdate = $_POST["seldate"];
            $stat = 5;
        }

        if($borrow == "1"){
            $tag = "Yes";
        }else{
            $tag = "No";
        }

        if($_POST["facility"] === "1"){
            if($_POST["restype"] === "1"){
                $type = 1;
                $rfee = $_POST["resfee"];

                if($method === "2"){
                    $tfee = $_POST["tfee"];
                    $mtag = "Gcash";
                    $total = ((int)$rfee + (int)$tfee);
                }else{
                    $tfee = 0;
                    $mtag = "Cash";
                    $total = $rfee;
                }

                $select = "INSERT INTO `bball_res`(`name`, `email`, `type`, `player`, `viewer`, `duration`, `start`, `borrow`, `method`, `rfee`, `tfee`, `vfee`, `total`, `resdate`,`status`) 
                VALUES ('$cust','$em','$type','1','0','$duration','$start','$borrow','$method','$rfee','$tfee', NULL,'$total', '$resdate', '$stat')";

                $result = mysqli_query($conn, $select);

                if($result){

                    echo 
                        '
                            <script>
                                $( function(){
                                    $("div.remind").fadeIn(1000);
                                    $("div.remind span#message").html("A slot for '.$cust.' has been reserved successfully. Customer has been notified via email.");

                                    setTimeout( function(){
                                        location.href = "../admin/reservation.php";
                                    }, 1000);
                                });
                            </script> 
                        ';

                    $mailTo = $em;
                    $body =
                    '
                    <p style="text-align: center;"><img src="cid:logo" width="100px"></p>

                    <p style="text-align: center;">
                
                    Greetings from MRF!
                    <br>
                    <br>
                
                    You are receiving this email because you set a reservation <br>
                    for our Basketball Court at Facility Reservation System (MRF), <br>
                    please see details below:
                    
                    </p>
                    <br>
                    <br>
                    <table style="margin: 0 auto;">
                        <tr>
                            <td style="text-align: right; color: #CC3A40;">
                                Customer Name:
                            </td>
                            <td style="text-align: left; font-weight: bold;">
                                '.$cust.'
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: right; color: #CC3A40;">
                               Reservation Date:
                            </td>
                            <td style="text-align: left; font-weight: bold;">
                                '.$resdate.'
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: right; color: #CC3A40;">
                                Reservation Type:
                            </td>
                            <td style="text-align: left; font-weight: bold;">
                                Individual
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: right; color: #CC3A40;">
                                Borrow ball:
                            </td>
                            <td style="text-align: left; font-weight: bold;">
                                '.$tag.'
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: right; color: #CC3A40;">
                                Payment method:
                            </td>
                            <td style="text-align: left; font-weight: bold;">
                                '.$mtag.'
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: right; color: #CC3A40;">
                                Total:
                            </td>
                            <td style="text-align: left; font-weight: bold;">
                                '.$total.'
                            </td>
                        </tr>
                    </table>
                    <p style="text-align: center;">
                    
                    You can register now in our website at <a href="https://reservation-mrf.x10.mx/"> www.reservation-mrf.x10.mx </a> <br>
                    using the email you provided to our administrator <br>
                    to check your reservation status or <br>
                    reserve yourself in the future, in just a few clicks!
                
                    <br>
                    <br>
                
                    See you at our site!
                
                    <br>
                
                    <i style="font-size: 12px">Please contact our administrator if there will be any mistakes in your reservation</i>
                
                    <br>
                    <br>
                
                    - Facility Reservation System
                    </p>
                        ';
    
                        $subject = 'Facility Reservation System - Reservation Successful';
    
                        email($mailTo, $subject, $body);
                }else{
                    echo 
                        '
                            <script>
                                $( function(){
                                    $("div.remind").fadeIn(1000);
                                    $("div.remind span#message").html("An error has occured. Please double check your input and try again.");
                                });
                            </script> 
                        ';
                }
            }else if($_POST["restype"] === "2"){
                $type = 2;
                $rfee = $_POST["resfee"];
                $vfee = (int)$_POST["viewfee"];
                $duration = $_POST["hour"] . "h " . $_POST["mins"] . "m";
                $start = $_POST["start"];
                $time = date("g:i A", strtotime($start));

                if($method === "2"){
                    $tfee = $_POST["tfee"];
                    $mtag = "Gcash";
                    $total = ((int)$rfee + (int)$tfee + (int)$vfee);
                }else{
                    $tfee = 0;
                    $mtag = "Cash";
                    $total = ((int)$rfee + (int)$tfee + (int)$vfee);
                }

                $select = "INSERT INTO `bball_res`(`name`, `email`, `type`, `player`, `viewer`, `duration`, `start`, `borrow`, `method`, `rfee`, `tfee`, `vfee`, `total`, `resdate`, `status`) 
                VALUES ('$cust','$em','$type','$player','$viewer','$duration','$start','$borrow','$method','$rfee','$tfee','$vfee','$total', '$resdate', '$stat')";

                $result = mysqli_query($conn, $select);

                if($result){

                    echo 
                        '
                            <script>
                                $( function(){
                                    $("div.remind").fadeIn(1000);
                                    $("div.remind span#message").html("A slot for '.$cust.' has been reserved successfully. Customer has been notified via email.");

                                    setTimeout( function(){
                                        location.href = "../admin/reservation.php";
                                    }, 1000);
                                });
                            </script> 
                        ';

                    $mailTo = $em;
                    $body =
                    '
                    <p style="text-align: center;"><img src="cid:logo" width="100px"></p>

                    <p style="text-align: center;">
                    
                    Greetings from MRF!
                    <br>
                    <br>
                    
                    You are receiving this email because you set a reservation <br>
                    for our Basketball Court at Facility Reservation System (MRF), <br>
                    please see details below:
                    
                    </p>
                    <br>
                    <br>
                    <table style="margin: 0 auto;">
                        <tr>
                            <td style="text-align: right; color: #CC3A40;">
                                Customer Name:
                            </td>
                            <td style="text-align: left; font-weight: bold;">
                                '.$cust.'
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: right; color: #CC3A40;">
                               Reservation Date:
                            </td>
                            <td style="text-align: left; font-weight: bold;">
                                '.$resdate.'
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <br>
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: right; color: #CC3A40;">
                                Reservation Type:
                            </td>
                            <td style="text-align: left; font-weight: bold;">
                                Group
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: right; color: #CC3A40;">
                                Start Time:
                            </td>
                            <td style="text-align: left; font-weight: bold;">
                                '.$time.'
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: right; color: #CC3A40;">
                                Maximum Capacity:
                            </td>
                            <td style="text-align: left; font-weight: bold;">
                                '.$cap.'
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: right; color: #CC3A40;">
                                <br>
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: right; color: #CC3A40;">
                                No. of Players:
                            </td>
                            <td style="text-align: left; font-weight: bold;">
                                '.$player.'
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: right; color: #CC3A40;">
                                No. of Viewers:
                            </td>
                            <td style="text-align: left; font-weight: bold;">
                                '.$viewer.'
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: right; color: #CC3A40;">
                                Duration:
                            </td>
                            <td style="text-align: left; font-weight: bold;">
                                '.$duration.'
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: right; color: #CC3A40;">
                                Borrowed ball:
                            </td>
                            <td style="text-align: left; font-weight: bold;">
                                '.$tag.'
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: right; color: #CC3A40;">
                                Payment method:
                            </td>
                            <td style="text-align: left; font-weight: bold;">
                                '.$mtag.'
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: right; color: gray;" colspan="1">
                                <br>
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: right; color: gray;" colspan="1">
                                Fees
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: right; color: #CC3A40;">
                                Reservation:
                            </td>
                            <td style="text-align: left; font-weight: bold;">
                                '.$rfee.'
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: right; color: gray;">
                                <i style="font-size: .65rem;"> (Reg. + Adtl. Players)</i>
                            </td>
                            <td style="text-align: left; font-weight: bold;">
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: right; color: #CC3A40;">
                                Viewers:
                            </td>
                            <td style="text-align: left; font-weight: bold;">
                                '.$vfee.'
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: right; color: #CC3A40;">
                                Transfer Fee:
                            </td>
                            <td style="text-align: left; font-weight: bold;">
                                '.$tfee.'
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: right; color: gray;">
                                <i style="font-size: .65rem;"> (For Gcash Payment)</i>
                            </td>
                            <td style="text-align: left; font-weight: bold;">
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: right; color: #CC3A40;">
                                Total:
                            </td>
                            <td style="text-align: left; font-weight: bold;">
                                '.$total.'
                            </td>
                        </tr>
                    </table>
                    <p style="text-align: center;">
                    
                    You can register now in our website at <a href="https://reservation-mrf.x10.mx/"> www.reservation-mrf.x10.mx </a> <br>
                    using the email you provided to our administrator <br>
                    to check your reservation status or <br>
                    reserve yourself in the future, in just a few clicks!
                    
                    <br>
                    <br>
                    
                    See you at our site!
                    
                    <br>
                    <br>
                    
                    <i style="font-size: 12px">Please contact our administrator if there will be any mistakes in your reservation</i>
                    
                    <br>
                    <br>
                    
                    - Facility Reservation System
                    </p>
                        ';
    
                        $subject = 'Facility Reservation System - Reservation Successful';
    
                        email($mailTo, $subject, $body);
                }else{
                    echo 
                        '
                            <script>
                                $( function(){
                                    $("div.remind").fadeIn(1000);
                                    $("div.remind span#message").html("An error has occured. Please double check your input and try again.");
                                });
                            </script> 
                        ';
                }
            }
        }else if($_POST["facility"] === "2"){
            $start = $_POST["start"];
            $time = date("g:i A", strtotime($start));
            $rfee = $_POST["resfee"];

            if($method === "2"){
                $tfee = $_POST["tfee"];
                $mtag = "Gcash";
                $total = ((int)$rfee + (int)$tfee);
            }else{
                $tfee = 0;
                $mtag = "Cash";
                $total = ($rfee + $tfee);
            }

            $select = "INSERT INTO `gym_res`(`name`, `email`, `start`, `method`, `duration`, `rfee`, `tfee`, `total`, `resdate`,`status`) VALUES ('$cust','$em','$start','$method','$duration','$rfee','$tfee','$total', '$resdate', '$stat')";

            $result = mysqli_query($conn, $select);

            if($result){

                echo 
                    '
                        <script>
                            $( function(){
                                $("div.remind").fadeIn(1000);
                                $("div.remind span#message").html("Gymnasium reservation for '.$cust.' has been reserved successfully. Customer has been notified via email.");

                                var url = new URL(window.location.href);

                                url.searchParams.delete("facility");

                                setTimeout( function(){
                                    // Update the browser history to reflect the URL without the parameter
                                    window.history.replaceState(null, null, url.toString());
                                
                                    // Reload the page
                                    location.reload();
                                }, 1000);
                            });
                        </script> 
                    ';

                $mailTo = $em;
                $body =
                '
                <p style="text-align: center;"><img src="cid:logo" width="100px"></p>

                <p style="text-align: center;">
                
                Greetings from MRF!
                <br>
                <br>
                
                You are receiving this email because you set a reservation <br>
                for our Gymnasium at Facility Reservation System (MRF), <br>
                please see details below:
                
                </p>
                <br>
                <br>
                <table style="margin: 0 auto;">
                    <tr>
                        <td style="text-align: right; color: #CC3A40;">
                            Customer Name:
                        </td>
                        <td style="text-align: left; font-weight: bold;">
                            '.$cust.'
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: right; color: #CC3A40;">
                           Reservation Date:
                        </td>
                        <td style="text-align: left; font-weight: bold;">
                            '.$resdate.'
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <br>
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: right; color: #CC3A40;">
                            Start Time:
                        </td>
                        <td style="text-align: left; font-weight: bold;">
                            '.$time.'
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: right; color: #CC3A40;">
                            Payment method:
                        </td>
                        <td style="text-align: left; font-weight: bold;">
                            '.$mtag.'
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: right; color: gray;" colspan="1">
                            <br>
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: right; color: #CC3A40;">
                            Reservation:
                        </td>
                        <td style="text-align: left; font-weight: bold;">
                            '.$rfee.'
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: right; color: #CC3A40;">
                            Transfer Fee:
                        </td>
                        <td style="text-align: left; font-weight: bold;">
                            '.$tfee.'
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: right; color: gray;">
                            <i style="font-size: .65rem;"> (For Gcash Payment)</i>
                        </td>
                        <td style="text-align: left; font-weight: bold;">
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: right; color: #CC3A40;">
                            Total:
                        </td>
                        <td style="text-align: left; font-weight: bold;">
                            '.$total.'
                        </td>
                    </tr>
                </table>
                <p style="text-align: center;">
                
                You can register now in our website at <a href="https://reservation-mrf.x10.mx/"> www.reservation-mrf.x10.mx </a> <br>
                using the email you provided to our administrator <br>
                to check your reservation status or <br>
                reserve yourself in the future, in just a few clicks!
                
                <br>
                You can also check rules, regulations, and other information about our facilities!
                <br>
                
                See you at our site!
                
                <br>
                <br>
                
                <i style="font-size: 12px">Please contact our administrator if there will be any mistakes in your reservation</i>
                
                <br>
                <br>
                
                - Facility Reservation System
                </p>
                    ';

                    $subject = 'Facility Reservation System - Reservation Successful';

                    email($mailTo, $subject, $body);
            }else{
                echo 
                    '
                        <script>
                            $( function(){
                                $("div.remind").fadeIn(1000);
                                $("div.remind span#message").html("An error has occured. Please double check your input and try again.");
                            });
                        </script> 
                    ';
            }
        }
    }
 ?>