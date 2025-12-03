<?php

define('DB_ENVIRONMENT', 'production');

define('__VERSION',             '2.0.89');

define('__KEY',					'LpYw96UwhDrgfp6lmny2AmiStUXh80IP');

define('__CLIENT_PUSH_APP_ID',		'95ff8bee-f106-4a4a-9de0-952cdc34f59a');
define('__CLIENT_PUSH_SECRETKEY',	'ZjkyZmE4MDktNWQ2My00M2ZmLTlkMTAtNDNhNDAxMzEwYzE2');
define('__COURIER_PUSH_APP_ID',		'293b14cb-19e3-4b3f-99a6-f33069bc38ed');
define('__COURIER_PUSH_SECRETKEY',	'ZDliM2RhNWYtNTRiMC00ZmQ2LTljMmUtZjM5ZTg1ZWJlZWE4');
define('__MANAGER_PUSH_APP_ID',		'84eb2256-9670-4de3-bd15-0afcfedf8a67');
define('__MANAGER_PUSH_SECRETKEY',	'OWEwY2UwOTctY2QwZC00OGEzLTkwMWEtN2UxOWU3MWYyOWI0');
define('__PUSH_API_URL',			'https://onesignal.com/api/v1/notifications');

define('__SMS_API_URL',			'gate.iqsms.ru');
define('__SMS_API_PORT',		80);
define('__SMS_LOGIN',			'z1570798201478');
define('__SMS_PASSWORD',		'706108');
define('__SMS_SENDER',			'KF');
define('__SMS_WAPURL',			'');

define('__SAYBOT_URL',  	    'https://app.saybot.ru/api/addPhones/');
define('__SAYBOT_CANCEL_URL',   'https://app.saybot.ru/api/calljobcancel/');
define('__SAYBOT_TOKEN',	    '1000045379.8058315152.nOLZ3sJ76qtMDGiJApAXczIZuE5lENB1ihfLl2BvDUw');
define('__SAYBOT_KEY_NO',       '71b543e9-1174-4d7d-ade5-0c29420789ac');
define('__SAYBOT_KEY_YES',      '6c3bac4c-a4ad-4bbd-b440-beb5e1900db7');
define('__SAYBOT_API_KEY',      'b628b46c-ca8f-4f6d-9019-d04401fb69ad');

define('__KIOSK_API_KEY',       'f233b7d8-b0f9-4d83-a9f2-995a0b035741');

//define('__MAP_KEY',				'AIzaSyCUwYSrTVFriVo_l4z1yhl47kFMGLDbsZw');
define('__MAP_KEY_YANDEX',		'1e3e96ab-24d0-4055-a2eb-ece707c6baff');
//define('__MAP_KEY_YANDEX',		'247507cd-4b56-4b1c-b511-ae999a49d559'); // old worked key
//define('__MAP_KEY_DADATA',		'30f96b79a32d22a8949cc379b47fa975a374362a');

define('__API_KEY',				'a6f29cf6-4d53-4bb9-b188-3f8f1efee4f8');
define('__API_KEY_FULL',		'ef36a9ca-0f42-4aa5-a8a5-08821766a1fe');
define('__CRON_KEY',			'bddd570d-1287-407c-8465-d2d4ae228363');
define('__PHONER_KEY',			'b5396bdd-605c-447c-a97b-042a54b8062f');

define('__REF_SECRET_KEY',		'iTpAPM0jfNn7HucpFuaAxzaDheFw2Jla');
define('__REF_SECRET_TTL',		3600);

define('__MAIL_FROM',			'mihail_vardanyan@mail.ru');

define('__TOKEN_EXPIRE',		-1);

define('__APP_IOS',				'https://itunes.apple.com/ru/app/id1466701540');
define('__APP_IOS_ID',			'1466701540');
define('__APP_ANDROID',			'https://play.google.com/store/apps/details?id=com.kfsamara.prandroid');
define('__APP_ANDROID_ID',		'com.kfsamara.prandroid');

define('__SMS_KEY',				'8d742aeb-31eb-4101-8437-888fa129d972');
define("__RECAPTCHA_V3_SECRET_KEY_FRONT",	'6LcoKpkfAAAAALxTfoYGskpANTyXdQlqDv8Wuvmk');
define("__RECAPTCHA_V3_SECRET_KEY_BACK",	'6LcoKpkfAAAAAKSnQ90nlPjOqPZEWtks6q43EUtr');
define("__RECAPTCHA_V3_URL",	'https://www.google.com/recaptcha/api/siteverify');

// External clients
define('__COURIER_GET_KEY',		'22cd6bcc-6393-4c34-a81d-f631c61a8e09');
define('__COURIER_PAY_KEY',		'eb6b22aa-677f-4eb0-9fd9-1d4199c8c90d');

// External DOM.RU
define('__DOMRU_OUT_KEY',       'fa00b5e1-d380-4796-b0b7-e71668bea8b0');
define('__DOMRU_IN_KEY',		'5RrE30qEzCZa');
define('__DOMRU_URL',           'https://vpbx084606564.domru.biz/crmapi/v1/');

// Payment
define('__SBER_USERNAME',		'p6318066847-api');
define('__SBER_PASSWORD',		DB_ENVIRONMENT === 'production' ? 'GsztoZxk' : 'kfsamara');
define('__SBER_URL',			DB_ENVIRONMENT === 'production' ? 'https://securepayments.sberbank.ru/payment/rest/register.do?' : 'https://3dsec.sberbank.ru/payment/rest/register.do?');
define('__SBER_URL_CHECK',		DB_ENVIRONMENT === 'production' ? 'https://securepayments.sberbank.ru/payment/rest/getOrderStatusExtended.do' : 'https://3dsec.sberbank.ru/payment/rest/getOrderStatusExtended.do?');
define('__SBER_FAIL_URL',		DB_ENVIRONMENT === 'production' ? 'https://kfsamara.ru/payment/fail.php' : 'http://localhost/payment/fail.php');
define('__SBER_SUCCESS_URL',	DB_ENVIRONMENT === 'production' ? 'https://kfsamara.ru/payment/success.php' : 'http://localhost/payment/success.php');

// Tinkoff
define('__TINKOFF_TERMINAL_ID', '1692793891996');
define('__TINKOFF_PASSWORD',    'rih0kwn1h8td7536');
define('__TINKOFF_URL',         'https://securepay.tinkoff.ru/v2/');
define('__TINKOFF_FAIL_URL',	DB_ENVIRONMENT === 'production' ? 'https://kfsamara.ru/payment/fail.php' : 'http://localhost/payment/fail.php');
define('__TINKOFF_SUCCESS_URL', DB_ENVIRONMENT === 'production' ? 'https://kfsamara.ru/payment/success.php' : 'http://localhost/payment/success.php');
define('__TINKOFF_PAY_KEY',     '15bdd8a4-a370-461e-a99d-b70738b3e64a');
// Tinkoff QR
define('__TINKOFF_QR_TERMINAL_ID',  '1706196354059');
define('__TINKOFF_QR_PASSWORD', 'u513254acnw34av7');
define('__TINKOFF_QR_PAY_KEY',  'dc6debd7-d120-4e00-905b-8ba75b92312b');

// CloudPayments
define('__CP_PUBLIC_ID',        'pk_bd2f989bb5bd3b3b821e0b5d7ec70');
define('__CP_PASSWORD',         '9698610aabc74b65ff23b368672fdfa4');
define('__CP_PAY_KEY',          '601b04c3-5ed4-4eca-bba3-082f8454a02a');
define('__CP_URL_CHARGE',       'https://api.cloudpayments.ru/payments/tokens/charge');
define('__CP_FAIL_URL',         DB_ENVIRONMENT === 'production' ? 'https://kfsamara.ru/payment/fail.php' : 'http://localhost/payment/fail.php');
define('__CP_SUCCESS_URL',      DB_ENVIRONMENT === 'production' ? 'https://kfsamara.ru/payment/success.php' : 'http://localhost/payment/success.php');

// Telegram bot
define('__TG_BOT_URL',			'https://api.telegram.org/bot1753109242:AAGMEjcUvPomeuoNydJksw99TwCuMv-Xdv4');
define('__TG_CHAT_ID',			-1001307680501);

// Settings
define('__SITE_NAME',			'KF Самара');
define('__SITE_URL',			'https://kfsamara.ru');
define('__SITE_DESCRIPTION',	'Шашлык Самара | Доставка шашлыка Самара KF. Быстрая доставка');
define('__SITE_KEYWORDS',		'доставка шашлыка в Самаре,доставка на дом,заказать шашлык с доставкой');

?>
