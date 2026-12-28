<?php

$dictionary = array(
	'HADISCOVERY_DISCOVERY_MODE' => 'режим обнаружения',
	'HADISCOVERY_MQTT_HOST' => 'Хост MQTT',
	'HADISCOVERY_MQTT_PORT' => 'Порт MQTT',
	'HADISCOVERY_AUTH_REQUIRED' => 'Требуется авторизация',
	'HADISCOVERY_BASE_TOPIC' => 'Базовый топик',
	'HADISCOVERY_DEBUG_MODE' => 'Режим отладки (дополнительное логирование)',
	'HADISCOVERY_CREATE_DEVICES' => 'Создавать устройства автоматически (экспериментально!)',
	'HADISCOVERY_CHECK_UNSUPPORTED' => 'проверить неподдерживаемые устройства',
	'HADISCOVERY_UNPAIR_ON_DELETE' => 'Отвязывать при удалении связанного простого устройства (экспериментально!)',
	'HADISCOVERY_IEEEADDR' => 'IEEE-адрес',
	'HADISCOVERY_IDENTIFIER' => 'Идентификатор',
	'HADISCOVERY_MANUFACTURER' => 'Производитель',
	'HADISCOVERY_MODEL' => 'Модель',
	'HADISCOVERY_HW_VERSION' => 'Версия оборудования',
	'HADISCOVERY_SW_VERSION' => 'Версия ПО',
	'HADISCOVERY_DEVICE_PAYLOAD' => 'Данные устройства',
	'HADISCOVERY_UNLINK' => 'отвязать',
	'HADISCOVERY_OBJECT_COMPONENT' => 'Объект (компонент)',
	'HADISCOVERY_OBJECT_COMPONENT_COLON' => 'Объект / компонент:',
	'HADISCOVERY_READ_PROCESSING' => 'обработка при чтении',
	'HADISCOVERY_WRITE_PROCESSING' => 'обработка при записи',
	'HADISCOVERY_CODE_HINT' => 'Доступно: $value, $linked_object, $linked_property',
	'HADISCOVERY_MQTT_TOPIC' => 'Топик MQTT',
	'HADISCOVERY_PAYLOAD' => 'Полезная нагрузка',
	'HADISCOVERY_LATEST_DATA' => 'Последние данные',
	'HADISCOVERY_PROCESS' => 'обработать',
	'HADISCOVERY_TOPIC' => 'Топик:',
	'HADISCOVERY_HELP_SEND_DETAILS' => 'Поддержку некоторых устройств можно улучшить — отправьте автору данные ниже',
	'HADISCOVERY_COPY_HINT' => 'Нажмите ниже, чтобы скопировать данные.',
	'HADISCOVERY_COPIED' => 'Текст скопирован в буфер обмена.',
	'HADISCOVERY_ALL_SUPPORTED' => 'Все найденные устройства должны поддерживаться полностью.',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
