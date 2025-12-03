<?php

	require_once __ENUMS	. 'accesstype.php';

	class accessInfo {

		public $action, $method, $type;

		function __construct($action, $method, $type = null) {
			$this->action = $action;
			$this->method = $method;
			$this->type = $type;
			return $this;
		}

		public static function create($action, $method, $type = null) {
			$instance = new self($action, $method, $type);
			return $instance;
		}

	}

?>