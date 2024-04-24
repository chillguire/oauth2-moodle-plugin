<?php

// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

require ('../../config.php');
require_once ('lib.php');

$clientid = required_param('client_id', PARAM_RAW);
$responsetype = required_param('response_type', PARAM_RAW);
$scope = optional_param('scope', false, PARAM_TEXT);
$state = optional_param('state', false, PARAM_TEXT);
$url = $CFG->wwwroot . '/local/oauth/login.php?client_id=' . $clientid . '&response_type=' . $responsetype;

if ($scope) {
    $url .= '&scope=' . $scope;
}

if ($state) {
    $url .= '&state=' . $state;
}

$PAGE->set_url($CFG->wwwroot . '/local/oauth/login.php');
$PAGE->set_context(context_system::instance());
$PAGE->set_pagelayout('login');

if (isloggedin() && !isguestuser()) {
    // include our OAuth2 Server object
    $server = oauth_get_server();

    $request = OAuth2\Request::createFromGlobals();
    $response = new OAuth2\Response();

    if (!$server->validateAuthorizeRequest($request, $response)) {
        $logparams = array('objectid' => $USER->id, 'other' => array('clientid' => $clientid, 'scope' => $scope));

        $event = \local_oauth\event\user_not_granted::create($logparams);
        $event->trigger();

        $response->send();
        die();
    }

    $isauthorized = get_authorization_from_form($url, $clientid, $scope);

    $logparams = array('objectid' => $USER->id, 'other' => array('clientid' => $clientid, 'scope' => $scope));

    if ($isauthorized) {
        $event = \local_oauth\event\user_granted::create($logparams);
        generate_token();
    } else {
        $event = \local_oauth\event\user_not_granted::create($logparams);
    }

    $event->trigger();

    // print the authorization code if the user has authorized your client
    $server->handleAuthorizeRequest($request, $response, $isauthorized, $USER->id);

    $response->send();
} else {
    $SESSION->wantsurl = $url;
    redirect(new moodle_url('/login/index.php'));
}

function generate_token()
{
    // lib/external/classes/util.php
    // login/token.php
    global $DB, $USER, $CFG;

    $tokenExists = $DB->get_record('external_tokens', array('userid' => $USER->id), 'token');
    if (!$tokenExists) {
        $service = $DB->get_record('external_services', array('shortname' => 'moodle_mobile_app', 'enabled' => 1));

        $token = new stdClass();
        $token->token = md5(uniqid((string) rand(), true));
        $token->userid = $USER->id;
        $token->tokentype = EXTERNAL_TOKEN_PERMANENT;
        $token->contextid = context_system::instance()->id;
        $token->creatorid = $USER->id;
        $token->timecreated = time();
        $token->externalserviceid = $service->id;
        // By default tokens are valid for 12 weeks.
        $token->validuntil = $token->timecreated + $CFG->tokenduration;
        $token->iprestriction = null;
        $token->sid = null;
        $token->lastaccess = null;
        $token->name = generate_token_name();
        // Generate the private token, it must be transmitted only via https.
        $token->privatetoken = random_string(64);
        $token->id = $DB->insert_record('external_tokens', $token);
    }

}

function generate_token_name(): string
{
    return get_string(
        'tokennameprefix',
        'webservice',
        random_string(5)
    );
}