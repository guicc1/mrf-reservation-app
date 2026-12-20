<div class="account">
    <div class="account-title">
        <span> ACCOUNTS </span>
        <span></span>
    </div>

    <div class="acc-cont">
        <div class="acc-left">
            <div class="acc-form">
                <p>
                    <span id="indicator"> Edit Credentials </span>
                </p>
                <form action="" method="post" autocomplete="off">
                    <p>
                        <input type="text" name="username" id="username" placeholder="Username" pattern=".{6,}" title="Must be atleast 6 characters long" required/>
                    </p>
                    <p>
                        <input type="text" name="name" id="name" placeholder="Name (Last, First M.I.)" required/>
                    </p>
                    <p>
                        <input type="password" name="password" id="password" placeholder="Password" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*\W).{8,}" title="Must have at least 1 number, 1 uppercase, 1 symbol, and at least 8 characters long"  required readonly/>
                        <span> Generate </span>
                    </p>
                    <p>
                        <input type="email" name="email" id="email" placeholder="Email" required/>
                    </p>
                    <p>
                        <input type="hidden" name="contact" id="contact" maxlength="11" placeholder="Contact Number" onkeypress="return (event.charCode !=8 && event.charCode == 0 || (event.charCode >= 48 && event.charCode <= 57))" required/>
                    </p>

                    <input type="hidden" name="pos" id="pos">
                    <input type="hidden" name="acc-id" id="acc-id">

                    <p>
                        <input type="submit" value="Save" name="save" id="save">
                    </p>

                </form>

                <?php
                    include("add.php");
                ?>

                <div class="add-btns">
                    <div class="add-cust">
                        <span> Add Customer </span>
                    </div>
                    <div class="add-admin">
                        <span> Add Admin </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="acc-right">
            <p id="search">
                <input type="text" id="searchInput" placeholder="Search by username or email">
            </p>
            <div class="acc-table">
                <table>
                    <th>Type</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Contact Number</th>
                    <th>Status</th>

                <?php
                    
                    $select = "SELECT a.*, b.*, c.*, a.id as `acc_id`,
                        b.id as `stat_id`, c.id as `type_id` from `accounts` a
                        INNER JOIN `acc_stat` b ON a.status = b.id 
                        INNER JOIN `acc_type` c ON a.type = c.id
                        order by a.type, a.username ASC, stat_id desc";

                    $result = mysqli_query($conn, $select);

                    if(mysqli_num_rows($result) > 0){
                        while($row = mysqli_fetch_assoc($result)){
                            ?>
                                <tr>
                                    <td style="display: none" id="accid">
                                        <?php echo $row["acc_id"];?>
                                    </td>
                                    <td style="display: none" id="fullname">
                                        <?php echo $row["fullname"];?>
                                    </td>
                                    <td style="display: none" id="password">
                                        <?php echo $row["password"];?>
                                    </td>
                                    <td style="display: none" id="email">
                                        <?php echo $row["email"];?>
                                    </td>
                                    <td id="type"><?php echo $row["type"];?></td>
                                    <td id="typeid" style="display: none"><?php echo $row["type_id"];?></td>
                                    <td id="username">
                                        <?php
                                            $user = $row['username'];
                                            if (strlen($user) > 15) {
                                                $user = substr($user, 0, 15) . '...';
                                                echo $user;
                                            }else{
                                                echo $user;
                                            }
                                        ?>
                                    </td>
                                    <td>
                                        <?php
                                            $email = $row['email'];
                                            if (strlen($email) >= 15) {
                                                $email = substr($email, 0, 15) . '...';
                                                echo $email;
                                            }else{
                                                echo $email;
                                            }
                                        ?>
                                    </td>
                                    <td id="contact"><?php echo $row["contact"];?></td>
                                    <td id="status"><?php echo $row["status"];?></td>
                                    <td style="display: none" id="stat_id">
                                        <?php echo $row["stat_id"];?>
                                    </td>
                                </tr>
                            
                            <?php
                        }
                    }

                ?>
                </table>
            </div>
            <div class="edit-btn">
                <div class="disable">
                    <span> Disable </span>
                </div>
                <div class="disable delete">
                    <span> Remove </span>
                </div>
            </div>
            <form action="" method="post" id="frm-click">
                <input type="hidden" name="click" id="click"/>
                <input type="hidden" name="acc-id" id="acc-id1"/>
                <input type="hidden" name="email" id="email1"/>
            </form>
        </div>
    </div>
</div>