<div class="container">
        <div class="content">
            <ul id="navs">
                <li id="menu" class="menu"></li>
                <li id="logonav"><a href="../index.php"><img id="logo" src="assets/logo.png" alt="msf logo"></a></li>
                <li class="dash"><a href="index.php" class="underline" id="navs-btn">Dashboard</a></li>
                <li class="help"><a href="helpdesk.php" class="underline" id="navs-btn">Helpdesk</a></li>
                <li class="res"><a href="reservation.php" class="underline" id="navs-btn">Reservation</a></li>
                <li class="tracking"><a href="tracker.php" class="underline" id="navs-btn">Tracker</a></li>
                <li class="about"><a href="about.php" class="underline" id="navs-btn">About</a></li>
                <li id="acc" class="acc">
                    <img src="assets/user.png" alt="username">

                    <img id="carret" src="assets/carret.png" alt="show">
                </li>
                <li id="guest" class="guest">
                    <a href="../loginreg/login.php?login" id="in">Sign In</a>
                </li>
                <li id="guest" class="guest">
                    <a href="../loginreg/register.php?register" id="up">Sign Up</a>
                </li>
            </ul>
            <div id="accopt">
                        <a href="profile.php"><?php echo $_SESSION["log"]; ?></a><br/>
                        <a href="loginreg/logout.php">Logout</a>
            </div>
        </div>
    </div>