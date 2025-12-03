<?php

	require_once __ENGINE	. 'base.php';
	require_once __DAL		. 'sms.php';

	class SmsBaseController extends BaseController {

		public function __construct($db, $controllerName) {
			parent::__construct($db, $controllerName);
		}

	}

	require_once 'ext/sms.php';

?>