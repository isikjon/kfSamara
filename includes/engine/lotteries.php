<?php

	require_once __ENGINE	. 'base.php';
	require_once __DAL		. 'lotteries.php';

	class LotteriesBaseController extends BaseController {

		public function __construct($db, $controllerName) {
			parent::__construct($db, $controllerName);
		}

	}

	require_once 'ext/lotteries.php';

?>