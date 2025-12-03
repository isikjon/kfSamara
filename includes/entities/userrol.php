<?php

	class userrolInfo {

		public $id, $userId, $roleId;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->userId = isset($data['userId']) ? (int)$data['userId'] : 0;
					$this->roleId = isset($data['roleId']) ? (int)$data['roleId'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->userId = (int)$data['UserId'];
					$this->roleId = (int)$data['RoleId'];
				}
			}
			return $this;
		}

		public static function create($id, $userId = null, $roleId = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->userId = $userId;
			$instance->roleId = $roleId;
			return $instance;
		}

	}

?>