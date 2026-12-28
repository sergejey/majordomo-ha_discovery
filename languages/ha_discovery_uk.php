<?php

$dictionary = array(
	'HADISCOVERY_DISCOVERY_MODE' => 'режим виявлення',
	'HADISCOVERY_MQTT_HOST' => 'Хост MQTT',
	'HADISCOVERY_MQTT_PORT' => 'Порт MQTT',
	'HADISCOVERY_AUTH_REQUIRED' => 'Потрібна авторизація',
	'HADISCOVERY_BASE_TOPIC' => 'Базовий топік',
	'HADISCOVERY_DEBUG_MODE' => 'Режим налагодження (додаткове логування)',
	'HADISCOVERY_CREATE_DEVICES' => 'Створювати пристрої автоматично (експериментально!)',
	'HADISCOVERY_CHECK_UNSUPPORTED' => 'перевірити непідтримувані пристрої',
	'HADISCOVERY_UNPAIR_ON_DELETE' => 'Відв\'язувати при видаленні пов\'язаного простого пристрою (експериментально!)',
	'HADISCOVERY_IEEEADDR' => 'IEEE-адреса',
	'HADISCOVERY_IDENTIFIER' => 'Ідентифікатор',
	'HADISCOVERY_MANUFACTURER' => 'Виробник',
	'HADISCOVERY_MODEL' => 'Модель',
	'HADISCOVERY_HW_VERSION' => 'Версія обладнання',
	'HADISCOVERY_SW_VERSION' => 'Версія ПЗ',
	'HADISCOVERY_DEVICE_PAYLOAD' => 'Дані пристрою',
	'HADISCOVERY_UNLINK' => 'відв\'язати',
	'HADISCOVERY_OBJECT_COMPONENT' => 'Об\'єкт (компонент)',
	'HADISCOVERY_OBJECT_COMPONENT_COLON' => 'Об\'єкт / компонент:',
	'HADISCOVERY_READ_PROCESSING' => 'обробка під час читання',
	'HADISCOVERY_WRITE_PROCESSING' => 'обробка під час запису',
	'HADISCOVERY_CODE_HINT' => 'Доступно: $value, $linked_object, $linked_property',
	'HADISCOVERY_MQTT_TOPIC' => 'Топік MQTT',
	'HADISCOVERY_PAYLOAD' => 'Корисне навантаження',
	'HADISCOVERY_LATEST_DATA' => 'Останні дані',
	'HADISCOVERY_PROCESS' => 'обробити',
	'HADISCOVERY_TOPIC' => 'Топік:',
	'HADISCOVERY_HELP_SEND_DETAILS' => 'Підтримку деяких пристроїв можна покращити — надішліть автору дані нижче',
	'HADISCOVERY_COPY_HINT' => 'Натисніть нижче, щоб скопіювати дані.',
	'HADISCOVERY_COPIED' => 'Текст скопійовано в буфер обміну.',
	'HADISCOVERY_ALL_SUPPORTED' => 'Усі знайдені пристрої мають підтримуватися повністю.',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
