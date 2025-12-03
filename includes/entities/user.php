<?php

	class userInfo {

		public $id, $areaId, $name, $password, $phone, $type, $online, $sections, $status, $description, $dateCreate, $dateModify;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->areaId = isset($data['areaId']) ? (int)$data['areaId'] : 0;
					$this->name = isset($data['name']) ? $data['name'] : null;
					$this->password = isset($data['password']) ? $data['password'] : null;
					$this->phone = isset($data['phone']) ? $data['phone'] : null;
					$this->type = isset($data['type']) ? (int)$data['type'] : 0;
					$this->online = isset($data['online']) ? (int)$data['online'] : 0;
					$this->sections = isset($data['sections']) ? $data['sections'] : null;
					$this->status = isset($data['status']) ? (int)$data['status'] : 0;
					$this->description = isset($data['description']) ? $data['description'] : null;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
					$this->dateModify = isset($data['dateModify']) ? (int)$data['dateModify'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->areaId = (int)$data['AreaId'];
					$this->name = $data['Name'];
					$this->password = $data['Password'];
					$this->phone = $data['Phone'];
					$this->type = (int)$data['Type'];
					$this->online = (int)$data['Online'];
					$this->sections = $data['Sections'];
					$this->status = (int)$data['Status'];
					$this->description = $data['Description'];
					$this->dateCreate = (int)$data['DateCreate'];
					$this->dateModify = (int)$data['DateModify'];
				}
			}
			return $this;
		}

		public static function create($id, $areaId = null, $name = null, $password = null, $phone = null, $type = null, $online = null, $sections = null, $status = null, $description = null, $dateCreate = null, $dateModify = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->areaId = $areaId;
			$instance->name = $name;
			$instance->password = $password;
			$instance->phone = $phone;
			$instance->type = $type;
			$instance->online = $online;
			$instance->sections = $sections;
			$instance->status = $status;
			$instance->description = $description;
			$instance->dateCreate = $dateCreate;
			$instance->dateModify = $dateModify;
			return $instance;
		}

	}

?>