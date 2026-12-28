<?php

$dictionary = array(
	'HADISCOVERY_DISCOVERY_MODE' => 'discovery mode',
	'HADISCOVERY_MQTT_HOST' => 'MQTT host',
	'HADISCOVERY_MQTT_PORT' => 'MQTT port',
	'HADISCOVERY_AUTH_REQUIRED' => 'Authorization required',
	'HADISCOVERY_BASE_TOPIC' => 'Base topic',
	'HADISCOVERY_DEBUG_MODE' => 'Debug mode (extra logging)',
	'HADISCOVERY_CREATE_DEVICES' => 'Create devices automatically (experimental!)',
	'HADISCOVERY_CHECK_UNSUPPORTED' => 'check for unsupported devices',
	'HADISCOVERY_UNPAIR_ON_DELETE' => 'Un-pair on linked simple device deletion (experimental!)',
	'HADISCOVERY_IEEEADDR' => 'IEEE address',
	'HADISCOVERY_IDENTIFIER' => 'Identifier',
	'HADISCOVERY_MANUFACTURER' => 'Manufacturer',
	'HADISCOVERY_MODEL' => 'Model',
	'HADISCOVERY_HW_VERSION' => 'Hardware version',
	'HADISCOVERY_SW_VERSION' => 'Software version',
	'HADISCOVERY_DEVICE_PAYLOAD' => 'Device payload',
	'HADISCOVERY_UNLINK' => 'unlink',
	'HADISCOVERY_OBJECT_COMPONENT' => 'Object (Component)',
	'HADISCOVERY_OBJECT_COMPONENT_COLON' => 'Object / Component:',
	'HADISCOVERY_READ_PROCESSING' => 'read processing',
	'HADISCOVERY_WRITE_PROCESSING' => 'write processing',
	'HADISCOVERY_CODE_HINT' => 'You can use: $value, $linked_object, $linked_property',
	'HADISCOVERY_MQTT_TOPIC' => 'MQTT topic',
	'HADISCOVERY_PAYLOAD' => 'Payload',
	'HADISCOVERY_LATEST_DATA' => 'Latest data',
	'HADISCOVERY_PROCESS' => 'process',
	'HADISCOVERY_TOPIC' => 'Topic:',
	'HADISCOVERY_HELP_SEND_DETAILS' => 'Support of some devices can be improved and you can help by sending details below to the author',
	'HADISCOVERY_COPY_HINT' => 'Hit below to copy data.',
	'HADISCOVERY_COPIED' => 'Text copied to clipboard.',
	'HADISCOVERY_ALL_SUPPORTED' => 'All devices found should be fully supported.',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
