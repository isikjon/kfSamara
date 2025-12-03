<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'cookorder.php';

	class CookordersBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM cookorders' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'cookorderInfo');
		}

		public function add(cookorderInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO cookorders ( AreaId, DayShiftId, OrderId, CookId, CookName, OrderItemId, OrderItemName, SectionId, SectionName, Price, Quantity, Percent, PercentType, Status, DateFinish, DateCreate ) VALUES ( ' . parent::value(isset($data->areaId) ? $data->areaId : NULL) . ', ' . parent::value(isset($data->dayShiftId) ? $data->dayShiftId : NULL) . ', ' . parent::value(isset($data->orderId) ? $data->orderId : NULL) . ', ' . parent::value(isset($data->cookId) ? $data->cookId : NULL) . ', ' . parent::quote(isset($data->cookName) ? $data->cookName : NULL) . ', ' . parent::value(isset($data->orderItemId) ? $data->orderItemId : NULL) . ', ' . parent::quote(isset($data->orderItemName) ? $data->orderItemName : NULL) . ', ' . parent::value(isset($data->sectionId) ? $data->sectionId : NULL) . ', ' . parent::quote(isset($data->sectionName) ? $data->sectionName : NULL) . ', ' . parent::value(isset($data->price) ? $data->price : NULL) . ', ' . parent::value(isset($data->quantity) ? $data->quantity : NULL) . ', ' . parent::value(isset($data->percent) ? $data->percent : NULL) . ', ' . parent::value(isset($data->percentType) ? $data->percentType : NULL) . ', ' . parent::value(isset($data->status) ? $data->status : NULL) . ', ' . parent::value(isset($data->dateFinish) ? $data->dateFinish : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(cookorderInfo $data, $conditions) {
			$this->conn->prepare('UPDATE cookorders SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM cookorders' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/cookorders.php';

?>