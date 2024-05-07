<?php

require_once '../../config.php';
require_once ('lib.php');

\core\session\manager::write_close();

$codes = $DB->get_records('oauth_authorization_codes', array());

$server = oauth_get_server();

// Handle a request for an OAuth2.0 Access Token and send the response to the client
// $res = $server->handleTokenRequest(OAuth2\Request::createFromGlobals());
$body = OAuth2\Request::createFromGlobals();
$res = $server->handleTokenRequest($body);

if ($res->getStatusCode() === 200 && $res->getParameter('access_token')) {

	$user_id = buscar_codigo($codes, $body->request('code'));

	$token = $DB->get_record('external_tokens', array('userid' => $user_id), 'token');
	$user = $DB->get_record('user', array('id' => $user_id), 'username');
	// $res->setParameter('wstoken', $token->token);
	// $res->setParameter('username', $user->username);

	$newAcessToken = $token->token . '@' . $user->username;
	$res->setParameter('token', $res->getParameter('access_token'));
	$res->setParameter('access_token', $newAcessToken);
}

function buscar_codigo($codes, $codigo_a_buscar)
{

	foreach ($codes as $record) {
		if ($record->authorization_code == $codigo_a_buscar) {
			return $record->user_id; // El código se encontró en la tabla
		}
	}
	return 0; // El código no se encontró en la tabla
}

$res->send();