<?php

	require_once __ENGINE	. 'base.php';
	require_once __DAL		. 'refcalls.php';

	class RefcallsBaseController extends BaseController {

		public function __construct($db, $controllerName) {
			parent::__construct($db, $controllerName);
		}

	}

	require_once 'ext/refcalls.php';

?>