<?php

	class areastatisticInfo {

		public $id, $areaId, $areaName, $dayShiftId, $dayShiftDate, $users, $ordersCount, $ordersWithRate, $ordersPositive, $ordersNegative, $ordersNeutral, $rate, $log, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->areaId = isset($data['areaId']) ? (int)$data['areaId'] : 0;
					$this->areaName = isset($data['areaName']) ? $data['areaName'] : null;
					$this->dayShiftId = isset($data['dayShiftId']) ? (int)$data['dayShiftId'] : 0;
					$this->dayShiftDate = isset($data['dayShiftDate']) ? (int)$data['dayShiftDate'] : 0;
					$this->users = isset($data['users']) ? $data['users'] : null;
					$this->ordersCount = isset($data['ordersCount']) ? (int)$data['ordersCount'] : 0;
					$this->ordersWithRate = isset($data['ordersWithRate']) ? (int)$data['ordersWithRate'] : 0;
					$this->ordersPositive = isset($data['ordersPositive']) ? (int)$data['ordersPositive'] : 0;
					$this->ordersNegative = isset($data['ordersNegative']) ? (int)$data['ordersNegative'] : 0;
					$this->ordersNeutral = isset($data['ordersNeutral']) ? (int)$data['ordersNeutral'] : 0;
					$this->rate = isset($data['rate']) ? (double)$data['rate'] : 0;
					$this->log = isset($data['log']) ? $data['log'] : null;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->areaId = (int)$data['AreaId'];
					$this->areaName = $data['AreaName'];
					$this->dayShiftId = (int)$data['DayShiftId'];
					$this->dayShiftDate = (int)$data['DayShiftDate'];
					$this->users = $data['Users'];
					$this->ordersCount = (int)$data['OrdersCount'];
					$this->ordersWithRate = (int)$data['OrdersWithRate'];
					$this->ordersPositive = (int)$data['OrdersPositive'];
					$this->ordersNegative = (int)$data['OrdersNegative'];
					$this->ordersNeutral = (int)$data['OrdersNeutral'];
					$this->rate = (double)$data['Rate'];
					$this->log = $data['Log'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $areaId = null, $areaName = null, $dayShiftId = null, $dayShiftDate = null, $users = null, $ordersCount = null, $ordersWithRate = null, $ordersPositive = null, $ordersNegative = null, $ordersNeutral = null, $rate = null, $log = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->areaId = $areaId;
			$instance->areaName = $areaName;
			$instance->dayShiftId = $dayShiftId;
			$instance->dayShiftDate = $dayShiftDate;
			$instance->users = $users;
			$instance->ordersCount = $ordersCount;
			$instance->ordersWithRate = $ordersWithRate;
			$instance->ordersPositive = $ordersPositive;
			$instance->ordersNegative = $ordersNegative;
			$instance->ordersNeutral = $ordersNeutral;
			$instance->rate = $rate;
			$instance->log = $log;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>