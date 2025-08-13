<?php
include_once "ad_codebase.php";
function validateUser($longUserName, $password) {
	// CONNECT TO THE ATUVE DIRECTORY SERVER
	$adConn = @ldap_connect($host);
    @ldap_set_option($adConn, LDAP_OPT_PROTOCOL_VERSION, 3);
    @ldap_set_option($adConn, LDAP_OPT_REFERRALS, 0);

    // TRY TO BIND - THIS CODE BLOCK WILL COME BACK WITH $ADAUTH SET TO 'ENG' OR 'SVC' OR 'NOADUTH' 
    if (@ldap_bind($adConn, $longUserName, $password)) {
        $userdn = @getDN($adConn, $username, $basedn);
        if (@checkGroupEx($ad, $userdn, @getDN($adConn, 'PWOTD Engineering', $basedn))) {
            $adAuth = 'ENG';
        } else if (@checkGroupEx($adConn, $userdn, @getDN($adConn, 'PWOTD Service', $basedn))) {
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
            if (($account->username == $username) && ($account->password == $password)) {
            	// FOUND A MATCH SO RETURN USERS ROLE
                return $account->role;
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