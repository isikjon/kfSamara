<?php

	class productrelationInfo {

		public $id, $sectionId, $sectionName;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->sectionId = isset($data['sectionId']) ? (int)$data['sectionId'] : 0;
					$this->sectionName = isset($data['sectionName']) ? $data['sectionName'] : null;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->sectionId = (int)$data['SectionId'];
					$this->sectionName = $data['SectionName'];
				}
			}
			return $this;
		}

		public static function create($id, $sectionId = null, $sectionName = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->sectionId = $sectionId;
			$instance->sectionName = $sectionName;
			return $instance;
		}

	}

?>