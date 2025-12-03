<?php

	require_once __ENGINE	. 'base.php';
	require_once __DAL		. 'license.php';

	if (!class_exists('LicenseBaseController')) {

		class LicenseBaseController extends BaseController {

			public function __construct($db, $controllerName) {
				parent::__construct($db, $controllerName);
			}

		}

		require_once 'ext/license.php';

	}

?>