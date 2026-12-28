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
	'HADISCOVERY_LOG_API_CREATE_DEVICE' => 'API-виклик створення пристрою: %s',
	'HADISCOVERY_LOG_API_CHECK_MISSING' => 'API-виклик перевірки відсутніх компонентів пристрою: %s',
	'HADISCOVERY_LOG_INCORRECT_MESSAGE' => 'Некоректне повідомлення',
	'HADISCOVERY_LOG_COMPONENT' => 'Компонент: %s
ID вузла: %s
ID об’єкта: %s
Дані:
%s',
	'HADISCOVERY_LOG_COULD_NOT_ADD_DEVICE' => 'Не вдалося додати пристрій:
%s',
	'HADISCOVERY_LOG_NO_DEVICE_DATA' => 'Немає даних пристрою:
%s',
	'HADISCOVERY_LOG_PROCESSING_DATA' => 'Обробка даних для %s:
%s',
	'HADISCOVERY_LOG_UNKNOWN_COMPONENT' => 'Повідомлення від невідомого компонента: %s',
	'HADISCOVERY_LOG_NEW_VALUE' => 'Нове значення %s <> %s (%s)',
	'HADISCOVERY_LOG_SET_TIMER_COMPONENT' => 'Встановлення таймера для нового компонента: %s',
	'HADISCOVERY_LOG_SET_TIMER_FROM_COMPONENT' => 'Встановлення таймера з компонента: %s',
	'HADISCOVERY_LOG_SET_TIMER' => 'Встановлення таймера: %s',
	'HADISCOVERY_LOG_CHECK_ATTRIBUTES' => 'Перевірка нових атрибутів для %s (device_id: %s) %s',
	'HADISCOVERY_LOG_CHECK_DEVICE_TYPE' => 'Перевірка типу пристрою для %s (device_id: %s) %s',
	'HADISCOVERY_LOG_TRY_CREATE_DEVICE' => 'Спроба створити простий пристрій для %s',
	'HADISCOVERY_LOG_ADDING_DEVICE' => 'Додавання нового пристрою: %s',
	'HADISCOVERY_LOG_UNLINKING_DEVICE' => 'Відв\'язування ha_device: %s',
	'HADISCOVERY_LOG_DELETING_DEVICE' => 'Видалення ha_device: %s',
	'HADISCOVERY_LOG_SENDING_PAYLOAD_ON' => 'Надсилання payload_on = %s',
	'HADISCOVERY_LOG_SENDING_PAYLOAD_OFF' => 'Надсилання payload_off = %s',
	'HADISCOVERY_LOG_SENDING_TO' => 'Надсилання в %s: %s',
	'HADISCOVERY_LOG_PROPERTY_SET_HANDLE' => 'propertySetHandle(%s, %s, %s)',
	'HADISCOVERY_LOG_SETTING_VALUE' => 'Встановлення значення %s для ID %s',
	'HADISCOVERY_LOG_DELETE_DEVICE' => 'Отримано DELETE_DEVICE: %s',
	'HADISCOVERY_LOG_CYCLE_START' => 'запущено',
	'HADISCOVERY_LOG_TOPICS_TO_WATCH' => 'Відстежувані топіки: %s (Усього: %s)',
	'HADISCOVERY_LOG_PATH' => 'Шлях: %s',
	'HADISCOVERY_LOG_SUBSCRIBING' => 'Підписка на: %s',
	'HADISCOVERY_LOG_PUBLISHING' => 'Публікація в %s: %s',
	'HADISCOVERY_LOG_CYCLE_CLOSED' => 'Неочікуване завершення циклу: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
