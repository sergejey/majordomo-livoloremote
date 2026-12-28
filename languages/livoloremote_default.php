<?php

$dictionary = array(
	'LIVOLOREMOTE_GATEWAY_IP' => 'Gateway IP',
	'LIVOLOREMOTE_KEY_NUMBER' => 'Key number',
	'LIVOLOREMOTE_REMOTE_ID' => 'Remote ID',
	'LIVOLOREMOTE_KEY_SHORT' => 'KEY #',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
