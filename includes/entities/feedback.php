<?php

	class feedbackInfo {

		public $id, $clientId, $name, $contact, $message, $isAdmin, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->clientId = isset($data['clientId']) ? (int)$data['clientId'] : 0;
					$this->name = isset($data['name']) ? $data['name'] : null;
					$this->contact = isset($data['contact']) ? $data['contact'] : null;
					$this->message = isset($data['message']) ? $data['message'] : null;
					$this->isAdmin = isset($data['isAdmin']) ? (int)$data['isAdmin'] : 0;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->clientId = (int)$data['ClientId'];
					$this->name = $data['Name'];
					$this->contact = $data['Contact'];
					$this->message = $data['Message'];
					$this->isAdmin = (int)$data['IsAdmin'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $clientId = null, $name = null, $contact = null, $message = null, $isAdmin = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->clientId = $clientId;
			$instance->name = $name;
			$instance->contact = $contact;
			$instance->message = $message;
			$instance->isAdmin = $isAdmin;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>