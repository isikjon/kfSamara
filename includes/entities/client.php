<?php

	class clientInfo {

		public $id, $phone, $name, $email, $status, $description, $refCode, $balance, $rankType, $birthDay, $discount, $dateModify, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->phone = isset($data['phone']) ? $data['phone'] : null;
					$this->name = isset($data['name']) ? $data['name'] : null;
					$this->email = isset($data['email']) ? $data['email'] : null;
					$this->status = isset($data['status']) ? (int)$data['status'] : 0;
					$this->description = isset($data['description']) ? $data['description'] : null;
					$this->refCode = isset($data['refCode']) ? $data['refCode'] : null;
					$this->balance = isset($data['balance']) ? (int)$data['balance'] : 0;
					$this->rankType = isset($data['rankType']) ? (int)$data['rankType'] : 0;
					$this->birthDay = isset($data['birthDay']) ? (int)$data['birthDay'] : 0;
					$this->discount = isset($data['discount']) ? (int)$data['discount'] : 0;
					$this->dateModify = isset($data['dateModify']) ? (int)$data['dateModify'] : 0;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->phone = $data['Phone'];
					$this->name = $data['Name'];
					$this->email = $data['Email'];
					$this->status = (int)$data['Status'];
					$this->description = $data['Description'];
					$this->refCode = $data['RefCode'];
					$this->balance = (int)$data['Balance'];
					$this->rankType = (int)$data['RankType'];
					$this->birthDay = (int)$data['BirthDay'];
					$this->discount = (int)$data['Discount'];
					$this->dateModify = (int)$data['DateModify'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $phone = null, $name = null, $email = null, $status = null, $description = null, $refCode = null, $balance = null, $rankType = null, $birthDay = null, $discount = null, $dateModify = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->phone = $phone;
			$instance->name = $name;
			$instance->email = $email;
			$instance->status = $status;
			$instance->description = $description;
			$instance->refCode = $refCode;
			$instance->balance = $balance;
			$instance->rankType = $rankType;
			$instance->birthDay = $birthDay;
			$instance->discount = $discount;
			$instance->dateModify = $dateModify;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>