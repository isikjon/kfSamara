<?php

	require_once __ENGINE	. 'base.php';
	require_once __DAL		. 'storeingredients.php';

	class StoreingredientsBaseController extends BaseController {

		public function __construct($db, $controllerName) {
			parent::__construct($db, $controllerName);
		}

	}

	require_once 'ext/storeingredients.php';

?>