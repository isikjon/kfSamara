<?php

	class imageInfo {

		public $id, $type, $index;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->type = isset($data['type']) ? $data['type'] : null;
					$this->index = isset($data['index']) ? $data['index'] : null;
				} else {
					$this->id = (int)$data['Id'];
					$this->type = $data['Type'];
					$this->index = (int)$data['Index'];
				}
			}
			return $this;
		}

	}

?>