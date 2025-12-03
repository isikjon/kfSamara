<?php

	require_once __ENGINE	. 'base.php';
	require_once __DAL		. 'discounts.php';

	class DiscountsBaseController extends BaseController {

		public function __construct($db, $controllerName) {
			parent::__construct($db, $controllerName);
		}

	}

	require_once 'ext/discounts.php';

?>