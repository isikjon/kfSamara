<?php

	class refnotificationInfo {

		public $id, $refUserId, $message, $status, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->refUserId = isset($data['refUserId']) ? (int)$data['refUserId'] : 0;
					$this->message = isset($data['message']) ? $data['message'] : null;
					$this->status = isset($data['status']) ? (int)$data['status'] : 0;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->refUserId = (int)$data['RefUserId'];
					$this->message = $data['Message'];
					$this->status = (int)$data['Status'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $refUserId = null, $message = null, $status = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->refUserId = $refUserId;
			$instance->message = $message;
			$instance->status = $status;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>