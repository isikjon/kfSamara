<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'fortunewheelpriz.php';

	class FortunewheelprizesBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM fortunewheelprizes' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'fortunewheelprizInfo');
		}

		public function add(fortunewheelprizInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO fortunewheelprizes ( Discount, ProductId, ProductName, Offline, FreeDelivery, IsEmpty, DateCreate ) VALUES ( ' . parent::value(isset($data->discount) ? $data->discount : NULL) . ', ' . parent::value(isset($data->productId) ? $data->productId : NULL) . ', ' . parent::quote(isset($data->productName) ? $data->productName : NULL) . ', ' . parent::quote(isset($data->offline) ? $data->offline : NULL) . ', ' . parent::value(isset($data->freeDelivery) ? $data->freeDelivery : NULL) . ', ' . parent::value(isset($data->isEmpty) ? $data->isEmpty : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(fortunewheelprizInfo $data, $conditions) {
			$this->conn->prepare('UPDATE fortunewheelprizes SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM fortunewheelprizes' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/fortunewheelprizes.php';

?>