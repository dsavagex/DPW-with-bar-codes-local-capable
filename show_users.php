<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Password Generator</title>
    <style>
        #spinner {
            font-size: 24px;
            font-weight: bold;
            font-family: Arial, sans-serif;
            z-index: 9999;
            margin-top: 2em;
        }
        #mainContent {
            display: none;
        }
    </style>
</head>

<?php
    // Disable output buffering so we can see the spinner
    while (ob_get_level()) ob_end_flush();
    ob_implicit_flush(true);
?>

<body>
    <div id="spinner">
        <img src="spinner.gif" style="width: 40px;" />
        <br>
        <span style="font-size: .4em;">thinking</span>
    </div>
    <div id="mainContent">

<?php

$showBarcodes = false;

if (isset($_POST['fastcdv_primary_flex3']) || 
    isset($_POST['prime_primeplus']) || 
    isset($_POST['flex2']) || 
    isset($_POST['allegro']) || 
    isset($_POST['vpw'])) 
{

    // ------------------------------------------------------------------------
    // TODO these next lines are commented out to jump over any user validation
    // ------------------------------------------------------------------------
    // $username      = strtolower($_POST['username']);
    // $longUserName  = $username ."@novabio.com";
    // $password      = $_POST['password'];
    $splash_days   = min((int)$_POST['splash_days'], 10);
    $machine_date  = $machineShowDate = $_POST['machine_date'];
    $machine_date .= ' 00:00';
    $machine_id    = strtoupper($_POST['machine_id']);
    $vpwDate       = $_POST['vpw_date'];
    if(isset($_POST['show_barcodes'])) {
        require_once 'Code128Barcode.php';
        $showBarcodes = true;
    }

    // ------------------------------------------------------------------------
    // TODO these next lines are commented out to jump over any user validation
    // ------------------------------------------------------------------------
    //     $userValidated = false;
    //     $userStatus = validateUser($username, $longUserName, $password);
    //     if ($userStatus == 'ENG' || $userStatus == 'SVC') {
    //         $userValidated = true;
    //     } else {
    //         echo '<span style="font-size: 14px; font-style: italic; color: red;">Not Authorized</span><hr>';
    //     }

}

// ------------------------------------------------------------------------
// TODO these next 2 lines are added to jump over any user validation
// ------------------------------------------------------------------------
$userValidated = true;
$userStatus = 'ENG';

if ($showBarcodes) { 
    // define the barcode functions
    function generateBarcodeBase64($text) {
        $image = Code128Barcode::generate($text, 3);
        ob_start();
        imagepng($image);
        $imageData = ob_get_clean();
        if ($image !== false) {
            imagedestroy($image);
        }
        return '<img src="data:image/png;base64,' . base64_encode($imageData) . '" />';
    }

    function embedBarcode($code, $colspan = 3) {
        return "<tr><td colspan=\"$colspan\" style=\"text-align: center;\">" . generateBarcodeBase64($code) . "</td></tr>";
    }
}

// -----------------------------------------------------------------
// FastCDV | Primary | Flex3 | BasicA/B/C | New PrimePlus
// -----------------------------------------------------------------
if ($userValidated && isset($_POST['fastcdv_primary_flex3'])) {

    try {
        $pwCode = new com("COMPasswordLibrary.COMPasswords");
    } catch (com_exception $e) {
        die("Password code layer 1 failed");
    }

    $userCode = '';

    switch($userStatus) {
    case 'ENG':

        if ($splash_days < 2) { 

            try {
                $engCode = $pwCode->EngineeringPassword($machine_date , $machine_id);
            } catch (com_exception $e) {
                die("Password code layer function 1 failed");
            }

            try {
                $svcCode = $pwCode->ServicePassword($machine_date , $machine_id);
            } catch (com_exception $e) {
                die("Password code layer function 2 failed");
            }
            
            $userCode .= "<tr><td>$machineShowDate</td><td>ENG</td><td class=\"pword\">" . $engCode . '</td></tr>';
            if ($showBarcodes) { 
                $userCode .= embedBarcode($engCode); 
            }
            $userCode .= "<tr><td>$machineShowDate</td><td>SVC</td><td class=\"pword\">" . $svcCode . '</td></tr>';
            if ($showBarcodes) { 
                $userCode .= embedBarcode($svcCode); 
            }

        } else {

            for ($x = 0 ; $x < $splash_days ; $x++) {
                $splash_date = $splashShowDate = date("m/d/Y", strtotime("$machine_date + $x days"));
                $splash_date .= ' 00:00';

                try {
                    $engCode = $pwCode->EngineeringPassword($splash_date , $machine_id);
                } catch (com_exception $e) {
                    die("Password code layer function 3 failed");
                }

                try {
                    $svcCode = $pwCode->ServicePassword($splash_date , $machine_id);
                } catch (com_exception $e) {
                    die("Password code layer function 4 failed");
                }

                $userCode .= "<tr><td>$splashShowDate</td><td>ENG</td><td class=\"pword\">" . $engCode . '</td></tr>';
                if ($showBarcodes) { 
                    $userCode .= embedBarcode($engCode); 
                }
                $userCode .= "<tr><td>$splashShowDate</td><td>SVC</td><td class=\"pword\">" . $svcCode . '</td></tr>';
                if ($showBarcodes) { 
                    $userCode .= embedBarcode($svcCode); 
                }
            }
        }

        break;

    default: // 'SVC':

        if ($splash_days < 2) { 

            try {
                $svcCode = $pwCode->ServicePassword($machine_date , $machine_id);
            } catch (com_exception $e) {
                die("Password code layer function 5 failed");
            }

            $userCode .= "<tr><td>$machineShowDate</td><td>SVC</td><td class=\"pword\">" . $svcCode . '</td></tr>';
            if ($showBarcodes) { 
                $userCode .= embedBarcode($svcCode); 
            }

        } else {

            $splash_request = true;
            for ($x = 0 ; $x < $splash_days ; $x++) {                
                $splash_date = $splashShowDate = date("m/d/Y", strtotime("$machine_date + $x days"));
                $splash_date .= ' 00:00';

                try {
                    $svcCode = $pwCode->ServicePassword($splash_date , $machine_id);
                } catch (com_exception $e) {
                    die("Password code layer function 6 failed");
                }

                $userCode .= "<tr><td>$splashShowDate</td><td>SVC</td><td class=\"pword\">" . $svcCode . '</td></tr>';
                if ($showBarcodes) { 
                    $userCode .= embedBarcode($svcCode); 
                }

            }
        }

       
    }

    echo '<table border="1" cellpadding="4px" cellspacing="0" style="font-size: 18px;">';
    echo '<tr><td colspan="3"><center>FastCDV | Primary | Flex3 | BasicA/B/C | New PrimePlus</center></td></tr>';
    echo '<tr><td colspan="3"><center>MachineID = <strong>'.$machine_id.'</strong></center></td></tr>';
    echo $userCode;
    echo "</table><hr>";
}

// -----------------------------------------------------------------
// Allegro
// -----------------------------------------------------------------
if ($userValidated && isset($_POST['allegro'])) {

    $userCode = '';
    $pwMod = '891061';
    $pwMin = '104470';
    $clgMult = '239';

    if ($splash_days < 2) { 

        list($month,$day,$year) = explode("/", $machineShowDate);  
        $next = 0; $py = 0;
        for ($x = 1 ; $x <= $day ; $x++) {
            $py = 3 + (int)$next + $x + (int)$month + (12 * ((int)$year - 2000));
            $next = ((($py * $py) % (int)$pwMod) * $clgMult) % (int)$pwMod;
        }
        $pwFinal = $next + $pwMin;
        $userCode .= '<tr>';
        $userCode .= '<td>' . $machineShowDate . '</td>';
        $userCode .= '<td class="pword">' . $pwFinal . '</td>';
        $userCode .= '</tr>';
        if ($showBarcodes) { 
            $userCode .= embedBarcode($pwFinal); 
        }

    } else {

        $splash_request = true;
        for ($y = 0 ; $y < $splash_days ; $y++) {                
            $splash_date = date("m/d/Y", strtotime("$machineShowDate + $y days"));
            list($month,$day,$year) = explode("/", $splash_date);
            $next = 0; $py = 0;
            for ($x = 1 ; $x <= $day ; $x++) {
                $py = 3 + (int)$next + $x + (int)$month + (12 * ((int)$year - 2000));
                $next = ((($py * $py) % $pwMod) * $clgMult) % $pwMod;
            }
            $pwFinal = $next + $pwMin;
            $userCode .= '<tr>';
            $userCode .= '<td>' . $splash_date . '</td>';
            $userCode .= '<td class="pword">' . $pwFinal . '</td>';
            $userCode .= '</tr>';
            if ($showBarcodes) { 
                $userCode .= embedBarcode($pwFinal); 
            }
        }
    }

    echo '<table border="1" cellpadding="4px" cellspacing="0" style="font-size: 18px;">';
    echo '<tr><td colspan="2"><center>Allegro</center></td></tr>';
    echo $userCode;
    echo "</table><hr>";
}

//-----------------------------------------------------------------
// Prime | PrimePlus
//-----------------------------------------------------------------
if ($userValidated && isset($_POST['prime_primeplus'])) {

    $userCode = '';

    if ($splash_days < 2) { 
        list($month,$day,$year) = explode("/", $machineShowDate);
        $code = ((((int)$month * (int)31) + ((int)$day * (int)$day)) * (int)137 ) + (((int)$year - (int)2000) * (int)16) + (int)5987;
        $userCode .= "<tr><td>$machineShowDate</td><td class=\"pword\">" . $code . '</td></tr>';
        if ($showBarcodes) { 
            $userCode .= embedBarcode($code); 
        }

    } else {

        for ($x = 0 ; $x < $splash_days ; $x++) {
            $splash_date = date("m/d/Y", strtotime("$machineShowDate + $x days"));
            list($month,$day,$year) = explode("/", $splash_date);
            $code = ((((int)$month * (int)31) + ((int)$day * (int)$day)) * (int)137 ) + (((int)$year - (int)2000) * (int)16) + (int)5987;
            $userCode .= "<tr><td>$splash_date</td><td class=\"pword\">" . $code . '</td></tr>';
            if ($showBarcodes) { 
                $userCode .= embedBarcode($code); 
            }
        }
    }

    echo '<table border="1" cellpadding="4px" cellspacing="0" style="font-size: 18px;">';
    echo '<tr><td colspan="2"><center>Prime | PrimePlus</center></td></tr>';
    echo $userCode;
    echo "</table><hr>";
}

//-----------------------------------------------------------------
// Flex2
//-----------------------------------------------------------------
if ($userValidated && isset($_POST['flex2'])) {

    try {
        $pwCode = new com("COMPasswordLibrary.COMPasswords");
    } catch (com_exception $e) {
        die("Password code layer 2 failed");
    }

        $userCode = '';

        switch($userStatus) {

        case 'ENG':

            if ($splash_days < 2) { 

                    try {
                        $engCode = $pwCode->LegacyAdminPassword($machine_date);
                    } catch (com_exception $e) {
                        echo "Password code layer function 7 failed";
                        break;
                    }

                    try {
                        $svcCode = $pwCode->LegacyServicePassword($machine_date);
                    } catch (com_exception $e) {
                        echo "Password code layer function 8 failed";
                        break;
                    }

                $userCode .= "<tr><td>$machineShowDate</td><td>Admin</td><td class=\"pword\">" . $engCode . '</td></tr>';
                if ($showBarcodes) { 
                    $userCode .= embedBarcode($engCode); 
                }
                $userCode .= "<tr><td>$machineShowDate</td><td>Service</td><td class=\"pword\">" . $svcCode . '</td></tr>';
                if ($showBarcodes) { 
                    $userCode .= embedBarcode($svcCode); 
                }

            } else {
                
                for ($x = 0 ; $x < $splash_days ; $x++) {
                    $splash_date = $splashShowDate = date("m/d/Y", strtotime("$machine_date + $x days"));
                    $splash_date .= ' 00:00';

                    try {
                        $engCode = $pwCode->LegacyAdminPassword($splash_date);
                    } catch (com_exception $e) {
                        echo "Password code layer function 9 failed";
                        break;
                    }

                    try {
                        $svcCode = $pwCode->LegacyServicePassword($splash_date);
                    } catch (com_exception $e) {
                        echo "Password code layer function 10 failed";
                        break;
                    }

                    $userCode .= "<tr><td>$splashShowDate</td><td>Admin</td><td class=\"pword\">" . $engCode . '</td></tr>';
                    if ($showBarcodes) { 
                        $userCode .= embedBarcode($engCode); 
                    }
                    $userCode .= "<tr><td>$splashShowDate</td><td>Service</td><td class=\"pword\">" . $svcCode . '</td></tr>';
                    if ($showBarcodes) { 
                        $userCode .= embedBarcode($svcCode); 
                    }
                }
            }
            break;

        default: // 'SVC':

            if ($splash_days < 2) { 

                try {
                    $svcCode = $pwCode->LegacyServicePassword($machine_date);
                } catch (com_exception $e) {
                    echo "Password code layer function 11 failed";
                    break;
                }

                $userCode .= "<tr><td>$machineShowDate</td><td>Service</td><td class=\"pword\">" . $svcCode . '</td></tr>';
                if ($showBarcodes) { 
                    $userCode .= embedBarcode($svcCode); 
                }

            } else {
                
                $splash_request = true;
                for ($x = 0 ; $x < $splash_days ; $x++) {                
                    $splash_date = $splashShowDate = date("m/d/Y", strtotime("$machine_date + $x days"));
                    $splash_date .= ' 00:00';

                    try {
                        $svcCode = $pwCode->LegacyServicePassword($splash_date);
                    } catch (com_exception $e) {
                        echo "Password code layer function 12 failed";
                        break;
                    }

                    $userCode .= "<tr><td>$splashShowDate</td><td>Service</td><td class=\"pword\">" . $svcCode . '</td></tr>';
                    if ($showBarcodes) { 
                        $userCode .= embedBarcode($svcCode); 
                    }
                }
            }
    }
    
    echo '<table border="1" cellpadding="4px" cellspacing="0" style="font-size: 18px;">';
    echo '<tr><td colspan="3"><center>Flex2</center></td></tr>';
    echo $userCode;
    echo "</table><hr>";
}

//-----------------------------------------------------------------
// NovaNET VPW Password...
//-----------------------------------------------------------------
if ($userValidated && isset($_POST['vpw'])) {
    $st = strtotime($vpwDate);
    $pc = strtotime(date("Y-m-d g a P",$st));
    $dsp = "$pc";
    $vpwPassword = "{$dsp[6]}{$dsp[3]}{$dsp[7]}-{$dsp[5]}{$dsp[9]}{$dsp[0]}-{$dsp[2]}{$dsp[8]}{$dsp[1]}{$dsp[4]}";
    $userCode = "<tr><td>$vpwDate</td><td class=\"pword\">$vpwPassword</td></tr>";
    if ($showBarcodes) { 
        $userCode .= embedBarcode($vpwPassword); 
    }
    
    echo '<table border="1" cellpadding="4px" cellspacing="0" style="font-size: 18px;">';
    echo '<tr><td colspan="2"><center>NovaNET Hourly</center></td></tr>';
    echo $userCode;
    echo '</table><hr>';
}
 

?>

    </div> <!-- end of mainContent -->
    <script>
        window.addEventListener('load', function () {
            document.getElementById('spinner').style.display = 'none';
            document.getElementById('mainContent').style.display = 'block';
        });
    </script>
</body>
</html>