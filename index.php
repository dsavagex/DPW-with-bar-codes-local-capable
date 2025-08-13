<!DOCTYPE html>

<style>
    div           { margin-bottom:    .25em; }
    body          { font-family:      arial; }
    button        { font-size:        14px; }
    .action_bttn  { width:            40px; }
    .action_input { width:            240px; }
    .app-title    { font-weight:      bold; }
    .bttn_label   { display:          inline-block; 
                    width:            240px; 
                    font-size:        12px; }
    .smallText    { font-size:        8px; }
    .subText      { font-style:       italic; 
                    font-size:        10px; }
    .login        { background-color: 6CF; }
    .results      { background-color: 6CC; }
    .pword        { font-family:      Consolas;
                    font-weight:      bold; }

</style>

<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

        <!-- TODO this is the production site line to use -->
        <!-- <title>Nova DPW</title> -->
        <!-- TODO this is the local site line to use -->
        <title>Local Nova DPW</title>

    </head>

    <body><center>

    	<?php 
            $defaultMachineDateStr = date("m/d/Y", strtotime('now'));
            $defaultVpwDateStr = date("Y-m-d g a P", strtotime('now'));
        ?>

        <div class = 'results'>
            <?php
            include_once "ad_codebase.php"; 
            include_once "show_users.php"; 
            if (!isset($username)) $username = '';
            if (!isset($password)) $password = '';
            ?>
        </div>

        <div class="login">
            <div class="login-screen">

                <!-- TODO this is the local site line to use -->
                <div class="app-title">Local Password Service</div>
                <!-- TODO this is the production site line to use -->
                <!-- <div class="app-title">Password Service</div> -->
                
                <div class="subText">
                    This version does not require a user name or password<br>
                    It will default to 'ENG' privilege where needed
                </div>    

                <div class="login-form">
                    <form action="" method="post">

                        <!--   TODO Commented out to stop user validation                      
                        <div>
                            <label class="bttn_label"><strong>Username</strong></label><br>
                            <input class="action_input" name="username" type="text" placeholder="username" autofocus="" value="<?php echo "$username"; ?>">
                        </div>

                        <div>
                            <label class="bttn_label"><strong>Password</strong></label><br>
                            <input class="action_input" name="password" type="password" placeholder="password" value="<?php echo "$password"; ?>">
                        </div>
                        -->

                        <div style="margin-top: 1em;">
                            <label class="bttn_label"><strong>Machine Date</strong><br><span class="subText">For All Except VPW</span></label><br>
                            <input class="action_input" name="machine_date" type="text" value="<?php echo "$defaultMachineDateStr"; ?>">
                        </div>

                        <div>
                            <label class="bttn_label"><strong>Machine ID</strong><br><span class="subText">FastCDV-Primary-Flex3-BasicA/B/C-New PrimePlus</span></label><br>
                            <input class="action_input" name="machine_id" type="text" placeholder="machine id" value='NEW'>
                        </div>

                        <div>
                            <label class="bttn_label"><strong>VPW Date</strong><br><span class="subText">Adjust to NovaNET time</span></label><br>
                            <input class="action_input" name="vpw_date" type="text" value="<?php echo "$defaultVpwDateStr"; ?>">
                        </div>

                        <div>
                            <label class="bttn_label"><strong>Splash Days</strong><br><span class="subText">Max of 10</span></label><br>
                            <input class="action_input" name="splash_days" type="text" value="1">
                        </div>

                        <div style="margin-top: 1em;">
                            <label class="bttn_label">
                                <input type="checkbox" name="show_barcodes" value="T">
                                Show Barcodes
                            </label>
                        </div>

                        <!-- this diables the form being submitted by hitting the enter key -->
                        <button type="submit" disabled style="display: none" aria-hidden="true"></button>

                        <div>
                            <button type="submit" name="fastcdv_primary_flex3">FastCDV | Primary | Flex3<br>BasicA | BasicB | BasicC | New PrimePlus</button>
                        </div>

                        <div>
                            <button type="submit" name="prime_primeplus">Prime | PrimePlus</button>
                        </div>

                        <div>
                            <button type="submit" name="flex2">Flex2</button>
                            <button type="submit" name="allegro">Allegro</button>
                            <button type="submit" name="vpw">VPW</button>
                        </div>

                    	<span style="font-size: .6em; color: darkgray;">
                    		Release v2.1 local -- from the Advanced Space/Time Lab Waltham
                        </span>

                    </form>
                </div>
            </div>
        </div>
    </center></body>
</html>