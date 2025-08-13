<?php

    try {
        $pwCode = new com("COMPasswordLibrary.COMPasswords");
    } catch (com_exception $e) {
        die("Password code layer 1 failed");
    }
    $machine_date='07/23/2025 00:00';
    $machine_id = '123123';
            try {
                $engCode = $pwCode->EngineeringPassword($machine_date , $machine_id);
            } catch (com_exception $e) {
                die("Password code layer function 1 failed");
            }
            echo "$machine_id -- $engCode";
?>
