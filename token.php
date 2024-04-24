<?php

// require ('../../config.php');
// require_once '../../config.php';
// require_once ('lib.php');

// \core\session\manager::write_close();

function oauth_get_server()
{
	// Autoloading (composer is preferred, but for this example let's just do this)
	require_once (__DIR__ . DIRECTORY_SEPARATOR . 'OAuth2' . DIRECTORY_SEPARATOR . 'Autoloader.php');
	OAuth2\Autoloader::register();

	$storage = new OAuth2\Storage\Moodle(array());

	// Pass a storage object or array of storage objects to the OAuth2 server class
	$server = new OAuth2\Server($storage);
	$server->setConfig('enforce_state', false);

	// Add the "Client Credentials" grant type (it is the simplest of the grant types)
	$server->addGrantType(new OAuth2\GrantType\ClientCredentials($storage));

	// Add the "Authorization Code" grant type (this is where the oauth magic happens)
	$server->addGrantType(new OAuth2\GrantType\AuthorizationCode($storage));

	return $server;
}

$server = oauth_get_server();

// $token = $DB->get_record('external_tokens', array('userid' => $USER->id), 'token');
// echo(print_r($token,true));

// Handle a request for an OAuth2.0 Access Token and send the response to the client
$server->handleTokenRequest(OAuth2\Request::createFromGlobals())->send();