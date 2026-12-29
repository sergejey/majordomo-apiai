<?php

$dictionary = array(
	'APIAI_CLIENT_TOKEN' => 'Токен клієнтського доступу',
	'APIAI_DEV_TOKEN' => 'Токен доступу розробника (необов’язково)',
	'APIAI_LANGUAGE' => 'Мова',
	'APIAI_VOICE_PRIORITY' => 'Пріоритет голосу',
	'APIAI_SESSION_TIMEOUT' => 'Тайм-аут клієнтської сесії (секунд)',
	'APIAI_PROCESS_UNKNOWN' => "Обробляти 'input.unknown'",
	'APIAI_TEST_QUERY' => 'Тестовий запит',
	'APIAI_TEST' => 'Перевірити',
	'APIAI_ACTIONS' => 'Дії',
	'APIAI_ENTITIES' => 'Сутності',
	'APIAI_AVAILABLE_VARIABLES' => 'Доступні змінні',
	'APIAI_AVAILABLE_FUNCTIONS' => 'Доступні функції',
	'APIAI_SEND' => 'Надіслати',
	'APIAI_ERROR_CODE' => 'Помилка в apiai "%s". Код: %s',
	'APIAI_ERROR' => 'Помилка в apiai "%s": %s',
	'APIAI_LANG_PT_BR' => 'Бразильська португальська',
	'APIAI_LANG_ZH_HK' => 'Китайська (кантонська)',
	'APIAI_LANG_ZH_CN' => 'Китайська (спрощена)',
	'APIAI_LANG_ZH_TW' => 'Китайська (традиційна)',
	'APIAI_LANG_EN' => 'Англійська',
	'APIAI_LANG_NL' => 'Нідерландська',
	'APIAI_LANG_FR' => 'Французька',
	'APIAI_LANG_DE' => 'Німецька',
	'APIAI_LANG_IT' => 'Італійська',
	'APIAI_LANG_JA' => 'Японська',
	'APIAI_LANG_KO' => 'Корейська',
	'APIAI_LANG_PT' => 'Португальська',
	'APIAI_LANG_RU' => 'Російська',
	'APIAI_LANG_ES' => 'Іспанська',
	'APIAI_LANG_UK' => 'Українська',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
