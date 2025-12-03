<?php

	class refcallInfo {

		public $id, $name, $phone, $email, $status, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->name = isset($data['name']) ? $data['name'] : null;
					$this->phone = isset($data['phone']) ? $data['phone'] : null;
					$this->email = isset($data['email']) ? $data['email'] : null;
					$this->status = isset($data['status']) ? $data['status'] : null;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->name = $data['Name'];
					$this->phone = $data['Phone'];
					$this->email = $data['Email'];
					$this->status = $data['Status'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $name = null, $phone = null, $email = null, $status = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->name = $name;
			$instance->phone = $phone;
			$instance->email = $email;
			$instance->status = $status;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>