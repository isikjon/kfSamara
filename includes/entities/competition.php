<?php

	class competitionInfo {

		public $id, $userId, $name, $type, $discount, $rankType, $topUp, $offline, $status, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->userId = isset($data['userId']) ? (int)$data['userId'] : 0;
					$this->name = isset($data['name']) ? $data['name'] : null;
					$this->type = isset($data['type']) ? (int)$data['type'] : 0;
					$this->discount = isset($data['discount']) ? (int)$data['discount'] : 0;
					$this->rankType = isset($data['rankType']) ? (int)$data['rankType'] : 0;
					$this->topUp = isset($data['topUp']) ? (int)$data['topUp'] : 0;
					$this->offline = isset($data['offline']) ? $data['offline'] : null;
					$this->status = isset($data['status']) ? (int)$data['status'] : 0;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->userId = (int)$data['UserId'];
					$this->name = $data['Name'];
					$this->type = (int)$data['Type'];
					$this->discount = (int)$data['Discount'];
					$this->rankType = (int)$data['RankType'];
					$this->topUp = (int)$data['TopUp'];
					$this->offline = $data['Offline'];
					$this->status = (int)$data['Status'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $userId = null, $name = null, $type = null, $discount = null, $rankType = null, $topUp = null, $offline = null, $status = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->userId = $userId;
			$instance->name = $name;
			$instance->type = $type;
			$instance->discount = $discount;
			$instance->rankType = $rankType;
			$instance->topUp = $topUp;
			$instance->offline = $offline;
			$instance->status = $status;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>