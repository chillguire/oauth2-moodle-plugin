<?php

require_once '../../config.php';
require_once ('lib.php');

\core\session\manager::write_close();

$codes = $DB->get_records('oauth_authorization_codes', array());

$server = oauth_get_server();

// Handle a request for an OAuth2.0 Access Token and send the response to the client
$body = OAuth2\Request::createFromGlobals();
$res = $server->handleTokenRequest($body);

if ($res->getStatusCode() === 200 && $res->getParameter('access_token')) {

	// $fp = fopen('mylog.log', 'w');
	// fwrite($fp, '------------------CODES');
	// fwrite($fp, print_r($codes, true));
	// fwrite($fp, '------------------body');
	// fwrite($fp, print_r($body->request('code'), true));
	// fwrite($fp, '------------------USER');
	// fwrite($fp, print_r($USER, true));
	// fwrite($fp, '------------------DB');
	// fwrite($fp, print_r($DB, true));
	// fwrite($fp, '------------------token');
	// fwrite($fp, print_r($token, true));

	$user_id = buscar_codigo($codes, $body->request('code'));

	// fwrite($fp, '------------------user_id');
	// fwrite($fp, print_r($user_id, true));

	$token = $DB->get_record('external_tokens', array('userid' => $user_id), 'token');
	$res->setParameter('wstoken', $token->token);
}

function buscar_codigo($codes, $codigo_a_buscar)
{
	// $fp = fopen('mylog2.log', 'w');
	// fwrite($fp, '------------------codes');
	// fwrite($fp, print_r($codes, true));
	// fwrite($fp, print_r($codigo_a_buscar, true));

	foreach ($codes as $record) {
		// fwrite($fp, '------------------record');
		// fwrite($fp, print_r($record, true));
		if ($record->authorization_code == $codigo_a_buscar) {
			return $record->user_id; // El código se encontró en la tabla
		}
	}
	return 0; // El código no se encontró en la tabla
}

$res->send();