<?php

	class storestorInfo {

		public $id, $areaId, $name, $description;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->areaId = isset($data['areaId']) ? (int)$data['areaId'] : 0;
					$this->name = isset($data['name']) ? $data['name'] : null;
					$this->description = isset($data['description']) ? $data['description'] : null;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->areaId = (int)$data['AreaId'];
					$this->name = $data['Name'];
					$this->description = $data['Description'];
				}
			}
			return $this;
		}

		public static function create($id, $areaId = null, $name = null, $description = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->areaId = $areaId;
			$instance->name = $name;
			$instance->description = $description;
			return $instance;
		}

	}

?>