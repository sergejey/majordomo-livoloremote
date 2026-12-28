<?php

$dictionary = array(
	'LIVOLOREMOTE_GATEWAY_IP' => 'IP-адрес шлюза',
	'LIVOLOREMOTE_KEY_NUMBER' => 'Номер кнопки',
	'LIVOLOREMOTE_REMOTE_ID' => 'ID пульта',
	'LIVOLOREMOTE_KEY_SHORT' => 'КНОПКА #',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
