<?php

	class promocodInfo {

		public $id, $userId, $code, $name, $discount, $discountPercent, $count, $total, $dateTill, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->userId = isset($data['userId']) ? (int)$data['userId'] : 0;
					$this->code = isset($data['code']) ? $data['code'] : null;
					$this->name = isset($data['name']) ? $data['name'] : null;
					$this->discount = isset($data['discount']) ? (int)$data['discount'] : 0;
					$this->discountPercent = isset($data['discountPercent']) ? (int)$data['discountPercent'] : 0;
					$this->count = isset($data['count']) ? (int)$data['count'] : 0;
					$this->total = isset($data['total']) ? (int)$data['total'] : 0;
					$this->dateTill = isset($data['dateTill']) ? (int)$data['dateTill'] : 0;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->userId = (int)$data['UserId'];
					$this->code = $data['Code'];
					$this->name = $data['Name'];
					$this->discount = (int)$data['Discount'];
					$this->discountPercent = (int)$data['DiscountPercent'];
					$this->count = (int)$data['Count'];
					$this->total = (int)$data['Total'];
					$this->dateTill = (int)$data['DateTill'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $userId = null, $code = null, $name = null, $discount = null, $discountPercent = null, $count = null, $total = null, $dateTill = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->userId = $userId;
			$instance->code = $code;
			$instance->name = $name;
			$instance->discount = $discount;
			$instance->discountPercent = $discountPercent;
			$instance->count = $count;
			$instance->total = $total;
			$instance->dateTill = $dateTill;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>