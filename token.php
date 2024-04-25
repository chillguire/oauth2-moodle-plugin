<?php

require_once '../../config.php';
require_once ('lib.php');

\core\session\manager::write_close();

$server = oauth_get_server();

// $token = $DB->get_record('external_tokens', array('userid' => $USER->id), 'token');
// echo(print_r($token,true));

// Handle a request for an OAuth2.0 Access Token and send the response to the client
$server->handleTokenRequest(OAuth2\Request::createFromGlobals())->send();