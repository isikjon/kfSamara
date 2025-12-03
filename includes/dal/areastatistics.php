<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'areastatistic.php';

	class AreastatisticsBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM areastatistics' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'areastatisticInfo');
		}

		public function add(areastatisticInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO areastatistics ( AreaId, AreaName, DayShiftId, DayShiftDate, Users, OrdersCount, OrdersWithRate, OrdersPositive, OrdersNegative, OrdersNeutral, Rate, Log, DateCreate ) VALUES ( ' . parent::value(isset($data->areaId) ? $data->areaId : NULL) . ', ' . parent::quote(isset($data->areaName) ? $data->areaName : NULL) . ', ' . parent::value(isset($data->dayShiftId) ? $data->dayShiftId : NULL) . ', ' . parent::value(isset($data->dayShiftDate) ? $data->dayShiftDate : NULL) . ', ' . parent::quote(isset($data->users) ? $data->users : NULL) . ', ' . parent::value(isset($data->ordersCount) ? $data->ordersCount : NULL) . ', ' . parent::value(isset($data->ordersWithRate) ? $data->ordersWithRate : NULL) . ', ' . parent::value(isset($data->ordersPositive) ? $data->ordersPositive : NULL) . ', ' . parent::value(isset($data->ordersNegative) ? $data->ordersNegative : NULL) . ', ' . parent::value(isset($data->ordersNeutral) ? $data->ordersNeutral : NULL) . ', ' . parent::value(isset($data->rate) ? $data->rate : NULL) . ', ' . parent::quote(isset($data->log) ? $data->log : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(areastatisticInfo $data, $conditions) {
			$this->conn->prepare('UPDATE areastatistics SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM areastatistics' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/areastatistics.php';

?>