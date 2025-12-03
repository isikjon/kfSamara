<?php

	require_once __ENGINE	. 'base.php';
	require_once __DAL		. 'dayshiftcashes.php';

	class DayshiftcashesBaseController extends BaseController {

		public function __construct($db, $controllerName) {
			parent::__construct($db, $controllerName);
		}

	}

	require_once 'ext/dayshiftcashes.php';

?>