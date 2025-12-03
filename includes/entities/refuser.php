<?php

	class refuserInfo {

		public $id, $name, $phone, $email, $username, $password, $code, $status, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->name = isset($data['name']) ? $data['name'] : null;
					$this->phone = isset($data['phone']) ? $data['phone'] : null;
					$this->email = isset($data['email']) ? $data['email'] : null;
					$this->username = isset($data['username']) ? $data['username'] : null;
					$this->password = isset($data['password']) ? $data['password'] : null;
					$this->code = isset($data['code']) ? $data['code'] : null;
					$this->status = isset($data['status']) ? (int)$data['status'] : 0;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->name = $data['Name'];
					$this->phone = $data['Phone'];
					$this->email = $data['Email'];
					$this->username = $data['Username'];
					$this->password = $data['Password'];
					$this->code = $data['Code'];
					$this->status = (int)$data['Status'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $name = null, $phone = null, $email = null, $username = null, $password = null, $code = null, $status = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->name = $name;
			$instance->phone = $phone;
			$instance->email = $email;
			$instance->username = $username;
			$instance->password = $password;
			$instance->code = $code;
			$instance->status = $status;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>