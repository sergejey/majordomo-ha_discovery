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
	'HADISCOVERY_LOG_API_CREATE_DEVICE' => 'API call to create device: %s',
	'HADISCOVERY_LOG_API_CHECK_MISSING' => 'API call to check missing components for device: %s',
	'HADISCOVERY_LOG_INCORRECT_MESSAGE' => 'Incorrect message',
	'HADISCOVERY_LOG_COMPONENT' => 'Component: %s
Node Id: %s
Object Id: %s
Data:
%s',
	'HADISCOVERY_LOG_COULD_NOT_ADD_DEVICE' => 'Could not add device:
%s',
	'HADISCOVERY_LOG_NO_DEVICE_DATA' => 'No device data:
%s',
	'HADISCOVERY_LOG_PROCESSING_DATA' => 'Processing data for %s:
%s',
	'HADISCOVERY_LOG_UNKNOWN_COMPONENT' => 'Message from unknown component: %s',
	'HADISCOVERY_LOG_NEW_VALUE' => 'New value %s <> %s (%s)',
	'HADISCOVERY_LOG_SET_TIMER_COMPONENT' => 'Setting timer for new component: %s',
	'HADISCOVERY_LOG_SET_TIMER_FROM_COMPONENT' => 'Setting timer from component: %s',
	'HADISCOVERY_LOG_SET_TIMER' => 'Setting timer: %s',
	'HADISCOVERY_LOG_CHECK_ATTRIBUTES' => 'Checking new attributes for %s (device_id: %s) %s',
	'HADISCOVERY_LOG_CHECK_DEVICE_TYPE' => 'Checking device type for %s (device_id: %s) %s',
	'HADISCOVERY_LOG_TRY_CREATE_DEVICE' => 'Trying to create simple device for %s',
	'HADISCOVERY_LOG_ADDING_DEVICE' => 'Adding new device: %s',
	'HADISCOVERY_LOG_UNLINKING_DEVICE' => 'Unlinking ha_device: %s',
	'HADISCOVERY_LOG_DELETING_DEVICE' => 'Deleting ha_device: %s',
	'HADISCOVERY_LOG_SENDING_PAYLOAD_ON' => 'Sending payload_on = %s',
	'HADISCOVERY_LOG_SENDING_PAYLOAD_OFF' => 'Sending payload_off = %s',
	'HADISCOVERY_LOG_SENDING_TO' => 'Sending to %s: %s',
	'HADISCOVERY_LOG_PROPERTY_SET_HANDLE' => 'propertySetHandle(%s, %s, %s)',
	'HADISCOVERY_LOG_SETTING_VALUE' => 'Setting value %s to ID %s',
	'HADISCOVERY_LOG_DELETE_DEVICE' => 'DELETE_DEVICE received: %s',
	'HADISCOVERY_LOG_CYCLE_START' => 'running',
	'HADISCOVERY_LOG_TOPICS_TO_WATCH' => 'Topics to watch: %s (Total: %s)',
	'HADISCOVERY_LOG_PATH' => 'Path: %s',
	'HADISCOVERY_LOG_SUBSCRIBING' => 'Subscribing to: %s',
	'HADISCOVERY_LOG_PUBLISHING' => 'Publishing to %s: %s',
	'HADISCOVERY_LOG_CYCLE_CLOSED' => 'Unexpected close of cycle: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
