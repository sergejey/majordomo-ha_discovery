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
	'HADISCOVERY_LOG_API_CREATE_DEVICE' => 'API-вызов создания устройства: %s',
	'HADISCOVERY_LOG_API_CHECK_MISSING' => 'API-вызов проверки недостающих компонентов устройства: %s',
	'HADISCOVERY_LOG_INCORRECT_MESSAGE' => 'Некорректное сообщение',
	'HADISCOVERY_LOG_COMPONENT' => 'Компонент: %s
ID узла: %s
ID объекта: %s
Данные:
%s',
	'HADISCOVERY_LOG_COULD_NOT_ADD_DEVICE' => 'Не удалось добавить устройство:
%s',
	'HADISCOVERY_LOG_NO_DEVICE_DATA' => 'Нет данных устройства:
%s',
	'HADISCOVERY_LOG_PROCESSING_DATA' => 'Обработка данных для %s:
%s',
	'HADISCOVERY_LOG_UNKNOWN_COMPONENT' => 'Сообщение от неизвестного компонента: %s',
	'HADISCOVERY_LOG_NEW_VALUE' => 'Новое значение %s <> %s (%s)',
	'HADISCOVERY_LOG_SET_TIMER_COMPONENT' => 'Установка таймера для нового компонента: %s',
	'HADISCOVERY_LOG_SET_TIMER_FROM_COMPONENT' => 'Установка таймера из компонента: %s',
	'HADISCOVERY_LOG_SET_TIMER' => 'Установка таймера: %s',
	'HADISCOVERY_LOG_CHECK_ATTRIBUTES' => 'Проверка новых атрибутов для %s (device_id: %s) %s',
	'HADISCOVERY_LOG_CHECK_DEVICE_TYPE' => 'Проверка типа устройства для %s (device_id: %s) %s',
	'HADISCOVERY_LOG_TRY_CREATE_DEVICE' => 'Попытка создать простое устройство для %s',
	'HADISCOVERY_LOG_ADDING_DEVICE' => 'Добавление нового устройства: %s',
	'HADISCOVERY_LOG_UNLINKING_DEVICE' => 'Отвязка ha_device: %s',
	'HADISCOVERY_LOG_DELETING_DEVICE' => 'Удаление ha_device: %s',
	'HADISCOVERY_LOG_SENDING_PAYLOAD_ON' => 'Отправка payload_on = %s',
	'HADISCOVERY_LOG_SENDING_PAYLOAD_OFF' => 'Отправка payload_off = %s',
	'HADISCOVERY_LOG_SENDING_TO' => 'Отправка в %s: %s',
	'HADISCOVERY_LOG_PROPERTY_SET_HANDLE' => 'propertySetHandle(%s, %s, %s)',
	'HADISCOVERY_LOG_SETTING_VALUE' => 'Установка значения %s для ID %s',
	'HADISCOVERY_LOG_DELETE_DEVICE' => 'Получено DELETE_DEVICE: %s',
	'HADISCOVERY_LOG_CYCLE_START' => 'запущен',
	'HADISCOVERY_LOG_TOPICS_TO_WATCH' => 'Отслеживаемые топики: %s (Всего: %s)',
	'HADISCOVERY_LOG_PATH' => 'Путь: %s',
	'HADISCOVERY_LOG_SUBSCRIBING' => 'Подписка на: %s',
	'HADISCOVERY_LOG_PUBLISHING' => 'Публикация в %s: %s',
	'HADISCOVERY_LOG_CYCLE_CLOSED' => 'Неожиданное завершение цикла: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
