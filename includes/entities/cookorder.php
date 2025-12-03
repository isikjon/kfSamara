<?php

	class cookorderInfo {

		public $id, $areaId, $dayShiftId, $orderId, $cookId, $cookName, $orderItemId, $orderItemName, $sectionId, $sectionName, $price, $quantity, $percent, $percentType, $status, $dateFinish, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->areaId = isset($data['areaId']) ? (int)$data['areaId'] : 0;
					$this->dayShiftId = isset($data['dayShiftId']) ? (int)$data['dayShiftId'] : 0;
					$this->orderId = isset($data['orderId']) ? (int)$data['orderId'] : 0;
					$this->cookId = isset($data['cookId']) ? (int)$data['cookId'] : 0;
					$this->cookName = isset($data['cookName']) ? $data['cookName'] : null;
					$this->orderItemId = isset($data['orderItemId']) ? (int)$data['orderItemId'] : 0;
					$this->orderItemName = isset($data['orderItemName']) ? $data['orderItemName'] : null;
					$this->sectionId = isset($data['sectionId']) ? (int)$data['sectionId'] : 0;
					$this->sectionName = isset($data['sectionName']) ? $data['sectionName'] : null;
					$this->price = isset($data['price']) ? (int)$data['price'] : 0;
					$this->quantity = isset($data['quantity']) ? (int)$data['quantity'] : 0;
					$this->percent = isset($data['percent']) ? (int)$data['percent'] : 0;
					$this->percentType = isset($data['percentType']) ? (int)$data['percentType'] : 0;
					$this->status = isset($data['status']) ? (int)$data['status'] : 0;
					$this->dateFinish = isset($data['dateFinish']) ? (int)$data['dateFinish'] : 0;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->areaId = (int)$data['AreaId'];
					$this->dayShiftId = (int)$data['DayShiftId'];
					$this->orderId = (int)$data['OrderId'];
					$this->cookId = (int)$data['CookId'];
					$this->cookName = $data['CookName'];
					$this->orderItemId = (int)$data['OrderItemId'];
					$this->orderItemName = $data['OrderItemName'];
					$this->sectionId = (int)$data['SectionId'];
					$this->sectionName = $data['SectionName'];
					$this->price = (int)$data['Price'];
					$this->quantity = (int)$data['Quantity'];
					$this->percent = (int)$data['Percent'];
					$this->percentType = (int)$data['PercentType'];
					$this->status = (int)$data['Status'];
					$this->dateFinish = (int)$data['DateFinish'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $areaId = null, $dayShiftId = null, $orderId = null, $cookId = null, $cookName = null, $orderItemId = null, $orderItemName = null, $sectionId = null, $sectionName = null, $price = null, $quantity = null, $percent = null, $percentType = null, $status = null, $dateFinish = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->areaId = $areaId;
			$instance->dayShiftId = $dayShiftId;
			$instance->orderId = $orderId;
			$instance->cookId = $cookId;
			$instance->cookName = $cookName;
			$instance->orderItemId = $orderItemId;
			$instance->orderItemName = $orderItemName;
			$instance->sectionId = $sectionId;
			$instance->sectionName = $sectionName;
			$instance->price = $price;
			$instance->quantity = $quantity;
			$instance->percent = $percent;
			$instance->percentType = $percentType;
			$instance->status = $status;
			$instance->dateFinish = $dateFinish;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>