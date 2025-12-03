<?php

	class storesectionInfo {

		public $id, $name, $description;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->name = isset($data['name']) ? $data['name'] : null;
					$this->description = isset($data['description']) ? $data['description'] : null;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->name = $data['Name'];
					$this->description = $data['Description'];
				}
			}
			return $this;
		}

		public static function create($id, $name = null, $description = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->name = $name;
			$instance->description = $description;
			return $instance;
		}

	}

?>