<?php

	require_once __ENGINE	. 'base.php';
	require_once __DAL		. 'storecarditems.php';

	class StorecarditemsBaseController extends BaseController {

		public function __construct($db, $controllerName) {
			parent::__construct($db, $controllerName);
		}

	}

	require_once 'ext/storecarditems.php';

?>