<?php

$dictionary = array(
	'APIAI_CLIENT_TOKEN' => 'Client access token',
	'APIAI_DEV_TOKEN' => 'Developer access token (optional)',
	'APIAI_LANGUAGE' => 'Language',
	'APIAI_VOICE_PRIORITY' => 'Voice priority level',
	'APIAI_SESSION_TIMEOUT' => 'Client session timeout (seconds)',
	'APIAI_PROCESS_UNKNOWN' => "Process 'input.unknown'",
	'APIAI_TEST_QUERY' => 'Test Query',
	'APIAI_TEST' => 'Test',
	'APIAI_ACTIONS' => 'Actions',
	'APIAI_ENTITIES' => 'Entities',
	'APIAI_AVAILABLE_VARIABLES' => 'Available variables',
	'APIAI_AVAILABLE_FUNCTIONS' => 'Available functions',
	'APIAI_SEND' => 'Send',
	'APIAI_ERROR_CODE' => 'Error in apiai "%s". Code: %s',
	'APIAI_ERROR' => 'Error in apiai "%s": %s',
	'APIAI_LANG_PT_BR' => 'Brazilian Portuguese',
	'APIAI_LANG_ZH_HK' => 'Chinese (Cantonese)',
	'APIAI_LANG_ZH_CN' => 'Chinese (Simplified)',
	'APIAI_LANG_ZH_TW' => 'Chinese (Traditional)',
	'APIAI_LANG_EN' => 'English',
	'APIAI_LANG_NL' => 'Dutch',
	'APIAI_LANG_FR' => 'French',
	'APIAI_LANG_DE' => 'German',
	'APIAI_LANG_IT' => 'Italian',
	'APIAI_LANG_JA' => 'Japanese',
	'APIAI_LANG_KO' => 'Korean',
	'APIAI_LANG_PT' => 'Portuguese',
	'APIAI_LANG_RU' => 'Russian',
	'APIAI_LANG_ES' => 'Spanish',
	'APIAI_LANG_UK' => 'Ukrainian',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
