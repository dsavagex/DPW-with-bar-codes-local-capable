<?php
$user = "dsavage@novabio.com";
$password = "YoloMexico1";
list($userName,) = explode("@",$user);
$host = 'ldap://dc2019az.novabio.com:389';
$domain = 'novabio.com';
$basedn = 'dc=novabio,dc=com';
$adAuth = 'in_process';

// start of AD/LDAP code block

// connect to AD server - set a couple options
$ad = @ldap_connect($host);
@ldap_set_option($ad, LDAP_OPT_PROTOCOL_VERSION, 3);
@ldap_set_option($ad, LDAP_OPT_REFERRALS, 0);

// try to bind - this code block will come back with $adAuth set to 'ENG' or 'SVC' or 'NOADUTH' 
if (@ldap_bind($ad, $user, $password)) {
	
	include_once "ad_codebase.php";

	$userdn = @getDN($ad, $userName, $basedn);

	if (@checkGroupEx($ad, $userdn, @getDN($ad, 'PWOTD Engineering', $basedn))) {
		$adAuth = 'NOVA-USER-AUTHORIZED-ENG';
	} else if (@checkGroupEx($ad, $userdn, @getDN($ad, 'PWOTD Service', $basedn))) {
		$adAuth = 'NOVA-USER-AUTHORIZED-SVC';
	} else {
		$adAuth = 'NOVA-USER-NOT-AUTHORIZED';
	}

	@ldap_unbind($ad);

} else {
	
	$adAuth = 'NOT-A-NOVA-USER';

}

// end of AD/LDAP code block

echo $adAuth;
?>
