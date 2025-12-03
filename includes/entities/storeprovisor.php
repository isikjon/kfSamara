<?php

	class storeprovisorInfo {

		public $id, $name, $description, $phone, $email, $inn, $dogovor, $address;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->name = isset($data['name']) ? $data['name'] : null;
					$this->description = isset($data['description']) ? $data['description'] : null;
					$this->phone = isset($data['phone']) ? $data['phone'] : null;
					$this->email = isset($data['email']) ? $data['email'] : null;
					$this->inn = isset($data['inn']) ? $data['inn'] : null;
					$this->dogovor = isset($data['dogovor']) ? $data['dogovor'] : null;
					$this->address = isset($data['address']) ? $data['address'] : null;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->name = $data['Name'];
					$this->description = $data['Description'];
					$this->phone = $data['Phone'];
					$this->email = $data['Email'];
					$this->inn = $data['Inn'];
					$this->dogovor = $data['Dogovor'];
					$this->address = $data['Address'];
				}
			}
			return $this;
		}

		public static function create($id, $name = null, $description = null, $phone = null, $email = null, $inn = null, $dogovor = null, $address = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->name = $name;
			$instance->description = $description;
			$instance->phone = $phone;
			$instance->email = $email;
			$instance->inn = $inn;
			$instance->dogovor = $dogovor;
			$instance->address = $address;
			return $instance;
		}

	}

?>