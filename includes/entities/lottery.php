<?php

	class lotteryInfo {

		public $id, $userId, $name, $description, $price, $discount, $promoCode, $rankType, $topUp, $offline, $status, $dateTill, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->userId = isset($data['userId']) ? (int)$data['userId'] : 0;
					$this->name = isset($data['name']) ? $data['name'] : null;
					$this->description = isset($data['description']) ? $data['description'] : null;
					$this->price = isset($data['price']) ? (int)$data['price'] : 0;
					$this->discount = isset($data['discount']) ? (int)$data['discount'] : 0;
					$this->promoCode = isset($data['promoCode']) ? (int)$data['promoCode'] : 0;
					$this->rankType = isset($data['rankType']) ? (int)$data['rankType'] : 0;
					$this->topUp = isset($data['topUp']) ? (int)$data['topUp'] : 0;
					$this->offline = isset($data['offline']) ? $data['offline'] : null;
					$this->status = isset($data['status']) ? (int)$data['status'] : 0;
					$this->dateTill = isset($data['dateTill']) ? (int)$data['dateTill'] : 0;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->userId = (int)$data['UserId'];
					$this->name = $data['Name'];
					$this->description = $data['Description'];
					$this->price = (int)$data['Price'];
					$this->discount = (int)$data['Discount'];
					$this->promoCode = (int)$data['PromoCode'];
					$this->rankType = (int)$data['RankType'];
					$this->topUp = (int)$data['TopUp'];
					$this->offline = $data['Offline'];
					$this->status = (int)$data['Status'];
					$this->dateTill = (int)$data['DateTill'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $userId = null, $name = null, $description = null, $price = null, $discount = null, $promoCode = null, $rankType = null, $topUp = null, $offline = null, $status = null, $dateTill = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->userId = $userId;
			$instance->name = $name;
			$instance->description = $description;
			$instance->price = $price;
			$instance->discount = $discount;
			$instance->promoCode = $promoCode;
			$instance->rankType = $rankType;
			$instance->topUp = $topUp;
			$instance->offline = $offline;
			$instance->status = $status;
			$instance->dateTill = $dateTill;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>