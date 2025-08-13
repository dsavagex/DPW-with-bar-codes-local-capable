<?php
include "accounts.php";

// THIS IS AN INCLUDE FOR THE DAILY PASSWORD SITE
function getDN($ad, $samaccountname, $basedn) {
	$result = @ldap_search($ad, $basedn, "(samaccountname={$samaccountname})", array('dn'));
	if (! $result) { return ''; }
	$entries = @ldap_get_entries($ad, $result);
	if ($entries['count'] > 0) { return $entries[0]['dn']; }
	return '';
}
function getCN($dn) {
	preg_match('/[^,]*/', $dn, $matchs, PREG_OFFSET_CAPTURE, 3);
	return $matchs[0][0];
}
function checkGroup($ad, $userdn, $groupdn) {
	$result = @ldap_read($ad, $userdn, "(memberof={$groupdn})", array('members'));
	if (! $result) { return false; }
	$entries = @ldap_get_entries($ad, $result);
	return ($entries['count'] > 0);
}
function checkGroupEx($ad, $userdn, $groupdn) {
	$result = @ldap_read($ad, $userdn, '(objectclass=*)', array('memberof'));
	if (! $result) { return false; }
	$entries = @ldap_get_entries($ad, $result);
	if ($entries['count'] <= 0) { return false; }
	if (empty($entries[0]['memberof'])) { return false; }
	for ($i = 0; $i < $entries[0]['memberof']['count']; $i ++) {
		if ($entries[0]['memberof'][$i] == $groupdn) { return true; }
		elseif (checkGroupEx($ad, $entries[0]['memberof'][$i], $groupdn)) { return true; }
	}
	return false;
}
function validateUser($userName,$longUserName, $passWord) {
	// TODO Tyrone Edit
	return 'ENG';
	global $accountList;
	
	if ($userName == '' || $passWord == '') return 'NOACCESS';

    $host = 'ldap://dc2019az.novabio.com:389';
    $domain = 'novabio.com';
    $basedn = 'dc=novabio,dc=com';
    $adAuth = 'in_process';

	// CONNECT TO THE ACTIVE DIRECTORY SERVER
	$adConn = @ldap_connect($host);
    @ldap_set_option($adConn, LDAP_OPT_PROTOCOL_VERSION, 3);
    @ldap_set_option($adConn, LDAP_OPT_REFERRALS, 0);

    // TRY TO BIND - THIS CODE BLOCK WILL COME BACK WITH $ADAUTH SET TO 'ENG' OR 'SVC' OR 'NOADUTH' 
    if (@ldap_bind($adConn, $longUserName, $passWord)) {
        $userDn = @getDN($adConn, $userName, $basedn);
        if (@checkGroupEx($adConn, $userDn, @getDN($adConn, 'PWOTD Engineering', $basedn))) {
            $adAuth = 'ENG';
        } else if (@checkGroupEx($adConn, $userDn, @getDN($adConn, 'PWOTD Service', $basedn))) {
            $adAuth = 'SVC';
        } else {
	    	// THE CALLER IS A NOVA PERSON - BUT NOT FOUND IN THE ENGINEERING OR SERVICE GROUPS
            $adAuth = 'NOADAUTH';
        }
        @ldap_unbind($adConn);
    } else {
    	// THE CALLER IS NOT A NOVA PERSON - NOT FOUND IN THE ACTIVE DIRECTORY
        $adAuth = 'NOADAUTH';
    }

    // THE CALLER IS NOT AUTHORIZED BY THE ACTIVE DIRECTORY SO WE CHECK THE LOCAL ACCOUNTS
    if ($adAuth == 'NOADAUTH') {
    	// ITERATE THE LOCAL ACCOUNTS
        foreach ($accountList as $key => $account) {
        	// CHECK FOR USERNAME PASSWORD MATCH
            if (($account[0] == $userName) && ($account[1] == $passWord)) {
            	// FOUND A MATCH SO RETURN USERS ROLE
                return $account[2]; // this will be 'ENG' or 'SVC'
            }
        }
        // DIDN'T FIND THE CALLER IN THE LOCAL ACCOUNTS
        return 'NOACCESS';
	} else {
		// RETURN THE ACTIVE DIRECTORY FOUND ROLE FOR THE CALLER
		return $adAuth;
	}
}
?>