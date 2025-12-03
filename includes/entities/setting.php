<?php

	class settingInfo {

		public $id, $areaId, $name, $code, $value, $isSecret;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->areaId = isset($data['areaId']) ? (int)$data['areaId'] : 0;
					$this->name = isset($data['name']) ? $data['name'] : null;
					$this->code = isset($data['code']) ? $data['code'] : null;
					$this->value = isset($data['value']) ? $data['value'] : null;
					$this->isSecret = isset($data['isSecret']) ? (int)$data['isSecret'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->areaId = (int)$data['AreaId'];
					$this->name = $data['Name'];
					$this->code = $data['Code'];
					$this->value = $data['Value'];
					$this->isSecret = (int)$data['IsSecret'];
				}
			}
			return $this;
		}

		public static function create($id, $areaId = null, $name = null, $code = null, $value = null, $isSecret = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->areaId = $areaId;
			$instance->name = $name;
			$instance->code = $code;
			$instance->value = $value;
			$instance->isSecret = $isSecret;
			return $instance;
		}

	}

?>