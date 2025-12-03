<?php

	require_once __ENTITIES	. 'access.php';

	require_once __ENUMS	. 'accesstype.php';

	class access {

		private $allowMethods = array();

		function __construct() {
		}

		public function init($data) {
			foreach ($data as $action => $methods) {
				foreach ($methods as $k => $v) array_push($this->allowMethods, accessInfo::create($action, $k, $v));
			}
		}

		public function allow(accessInfo $accessInfo) {
			if (sizeof($this->allowMethods) === 0) return true;
			for ($i = 0, $j = sizeof($this->allowMethods); $i < $j; $i++) {
				$item = $this->allowMethods[$i];
				if (strtolower($item->action) === strtolower($accessInfo->action) && strtolower($item->method) === strtolower($accessInfo->method)) {
					return $item->type === accessTypeEnum::ALLOW;
				}
			}
			return false;
		}

		public static function checkForbidden($method, $forbiddenMethods) {
			return in_array($method, $forbiddenMethods);
		}

	}

?>