<?php

	class fileInfo {

		public $type, $name;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->type = isset($data['type']) ? $data['type'] : null;
					$this->name = isset($data['name']) ? $data['name'] : null;
				} else {
					$this->type = $data['Type'];
					$this->name = (int)$data['Name'];
				}
			}
			return $this;
		}

	}

?>