<?php

	class discountInfo {

		public $id, $userId, $name, $discount, $discountPercent, $conditionAmount, $conditionTimeStart, $conditionTimeEnd, $dateTill, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->userId = isset($data['userId']) ? (int)$data['userId'] : 0;
					$this->name = isset($data['name']) ? $data['name'] : null;
					$this->discount = isset($data['discount']) ? (int)$data['discount'] : 0;
					$this->discountPercent = isset($data['discountPercent']) ? (int)$data['discountPercent'] : 0;
					$this->conditionAmount = isset($data['conditionAmount']) ? (int)$data['conditionAmount'] : 0;
					$this->conditionTimeStart = isset($data['conditionTimeStart']) ? $data['conditionTimeStart'] : null;
					$this->conditionTimeEnd = isset($data['conditionTimeEnd']) ? $data['conditionTimeEnd'] : null;
					$this->dateTill = isset($data['dateTill']) ? (int)$data['dateTill'] : 0;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->userId = (int)$data['UserId'];
					$this->name = $data['Name'];
					$this->discount = (int)$data['Discount'];
					$this->discountPercent = (int)$data['DiscountPercent'];
					$this->conditionAmount = (int)$data['ConditionAmount'];
					$this->conditionTimeStart = $data['ConditionTimeStart'];
					$this->conditionTimeEnd = $data['ConditionTimeEnd'];
					$this->dateTill = (int)$data['DateTill'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $userId = null, $name = null, $discount = null, $discountPercent = null, $conditionAmount = null, $conditionTimeStart = null, $conditionTimeEnd = null, $dateTill = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->userId = $userId;
			$instance->name = $name;
			$instance->discount = $discount;
			$instance->discountPercent = $discountPercent;
			$instance->conditionAmount = $conditionAmount;
			$instance->conditionTimeStart = $conditionTimeStart;
			$instance->conditionTimeEnd = $conditionTimeEnd;
			$instance->dateTill = $dateTill;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>