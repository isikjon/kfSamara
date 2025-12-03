<?php

	class mailingInfo {

		public $id, $userId, $name, $content, $type, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->userId = isset($data['userId']) ? (int)$data['userId'] : 0;
					$this->name = isset($data['name']) ? $data['name'] : null;
					$this->content = isset($data['content']) ? $data['content'] : null;
					$this->type = isset($data['type']) ? (int)$data['type'] : 0;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->userId = (int)$data['UserId'];
					$this->name = $data['Name'];
					$this->content = $data['Content'];
					$this->type = (int)$data['Type'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $userId = null, $name = null, $content = null, $type = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->userId = $userId;
			$instance->name = $name;
			$instance->content = $content;
			$instance->type = $type;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>