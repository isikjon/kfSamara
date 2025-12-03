<?php

	class refuserrequestInfo {

		public $id, $refUserId, $amount, $comment, $status, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->refUserId = isset($data['refUserId']) ? (int)$data['refUserId'] : 0;
					$this->amount = isset($data['amount']) ? (int)$data['amount'] : 0;
					$this->comment = isset($data['comment']) ? $data['comment'] : null;
					$this->status = isset($data['status']) ? (int)$data['status'] : 0;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->refUserId = (int)$data['RefUserId'];
					$this->amount = (int)$data['Amount'];
					$this->comment = $data['Comment'];
					$this->status = (int)$data['Status'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $refUserId = null, $amount = null, $comment = null, $status = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->refUserId = $refUserId;
			$instance->amount = $amount;
			$instance->comment = $comment;
			$instance->status = $status;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>