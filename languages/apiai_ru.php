<?php

$dictionary = array(
	'APIAI_CLIENT_TOKEN' => 'Токен клиентского доступа',
	'APIAI_DEV_TOKEN' => 'Токен доступа разработчика (необязательно)',
	'APIAI_LANGUAGE' => 'Язык',
	'APIAI_VOICE_PRIORITY' => 'Приоритет голоса',
	'APIAI_SESSION_TIMEOUT' => 'Тайм-аут клиентской сессии (секунд)',
	'APIAI_PROCESS_UNKNOWN' => "Обрабатывать 'input.unknown'",
	'APIAI_TEST_QUERY' => 'Тестовый запрос',
	'APIAI_TEST' => 'Проверить',
	'APIAI_ACTIONS' => 'Действия',
	'APIAI_ENTITIES' => 'Сущности',
	'APIAI_AVAILABLE_VARIABLES' => 'Доступные переменные',
	'APIAI_AVAILABLE_FUNCTIONS' => 'Доступные функции',
	'APIAI_SEND' => 'Отправить',
	'APIAI_ERROR_CODE' => 'Ошибка в apiai "%s". Код: %s',
	'APIAI_ERROR' => 'Ошибка в apiai "%s": %s',
	'APIAI_LANG_PT_BR' => 'Бразильский португальский',
	'APIAI_LANG_ZH_HK' => 'Китайский (кантонский)',
	'APIAI_LANG_ZH_CN' => 'Китайский (упрощённый)',
	'APIAI_LANG_ZH_TW' => 'Китайский (традиционный)',
	'APIAI_LANG_EN' => 'Английский',
	'APIAI_LANG_NL' => 'Нидерландский',
	'APIAI_LANG_FR' => 'Французский',
	'APIAI_LANG_DE' => 'Немецкий',
	'APIAI_LANG_IT' => 'Итальянский',
	'APIAI_LANG_JA' => 'Японский',
	'APIAI_LANG_KO' => 'Корейский',
	'APIAI_LANG_PT' => 'Португальский',
	'APIAI_LANG_RU' => 'Русский',
	'APIAI_LANG_ES' => 'Испанский',
	'APIAI_LANG_UK' => 'Украинский',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
