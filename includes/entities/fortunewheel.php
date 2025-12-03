<?php

	class fortunewheelInfo {

		public $id, $name, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->name = isset($data['name']) ? $data['name'] : null;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->name = $data['Name'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $name = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->name = $name;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>