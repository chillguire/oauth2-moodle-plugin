<?php

require_once '../../config.php';
require_once ('lib.php');

\core\session\manager::write_close();

$server = oauth_get_server();

// Handle a request for an OAuth2.0 Access Token and send the response to the client
$res = $server->handleTokenRequest(OAuth2\Request::createFromGlobals());

if ($res->getStatusCode() === 200 && $res->getParameter('access_token')) {
	$token = $DB->get_record('external_tokens', array('userid' => $USER->id), 'token');
	$res->setParameter('wstoken', $token->token);
}

$res->send();