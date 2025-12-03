<?php

	require_once __ENGINE	. 'base.php';
	require_once __DAL		. 'promocodes.php';

	class PromocodesBaseController extends BaseController {

		public function __construct($db, $controllerName) {
			parent::__construct($db, $controllerName);
		}

	}

	require_once 'ext/promocodes.php';

?>