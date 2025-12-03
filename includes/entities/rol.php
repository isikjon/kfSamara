<?php

	class rolInfo {

		public $id, $code, $name;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->code = isset($data['code']) ? $data['code'] : null;
					$this->name = isset($data['name']) ? $data['name'] : null;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->code = $data['Code'];
					$this->name = $data['Name'];
				}
			}
			return $this;
		}

		public static function create($id, $code = null, $name = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->code = $code;
			$instance->name = $name;
			return $instance;
		}

	}

?>