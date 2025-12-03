<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'clientranktyp.php';

	class ClientranktypesBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM clientranktypes' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'clientranktypInfo');
		}

		public function add(clientranktypInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO clientranktypes ( Name, Price, Discount, DeliveryFree, IsFirst, Count, DateCreate ) VALUES ( ' . parent::quote(isset($data->name) ? $data->name : NULL) . ', ' . parent::value(isset($data->price) ? $data->price : NULL) . ', ' . parent::value(isset($data->discount) ? $data->discount : NULL) . ', ' . parent::value(isset($data->deliveryFree) ? $data->deliveryFree : NULL) . ', ' . parent::value(isset($data->isFirst) ? $data->isFirst : NULL) . ', ' . parent::value(isset($data->count) ? $data->count : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(clientranktypInfo $data, $conditions) {
			$this->conn->prepare('UPDATE clientranktypes SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM clientranktypes' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/clientranktypes.php';

?>