<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'fortunewheelclient.php';

	class FortunewheelclientsBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM fortunewheelclients' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'fortunewheelclientInfo');
		}

		public function add(fortunewheelclientInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO fortunewheelclients ( ClientId, ClientName, Phone, Discount, DiscountCode, ProductId, ProductName, Offline, FreeDelivery, Price, IsUsed, Status, DateTill, DateCreate ) VALUES ( ' . parent::value(isset($data->clientId) ? $data->clientId : NULL) . ', ' . parent::quote(isset($data->clientName) ? $data->clientName : NULL) . ', ' . parent::quote(isset($data->phone) ? $data->phone : NULL) . ', ' . parent::value(isset($data->discount) ? $data->discount : NULL) . ', ' . parent::quote(isset($data->discountCode) ? $data->discountCode : NULL) . ', ' . parent::value(isset($data->productId) ? $data->productId : NULL) . ', ' . parent::quote(isset($data->productName) ? $data->productName : NULL) . ', ' . parent::quote(isset($data->offline) ? $data->offline : NULL) . ', ' . parent::value(isset($data->freeDelivery) ? $data->freeDelivery : NULL) . ', ' . parent::value(isset($data->price) ? $data->price : NULL) . ', ' . parent::value(isset($data->isUsed) ? $data->isUsed : NULL) . ', ' . parent::value(isset($data->status) ? $data->status : NULL) . ', ' . parent::value(isset($data->dateTill) ? $data->dateTill : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(fortunewheelclientInfo $data, $conditions) {
			$this->conn->prepare('UPDATE fortunewheelclients SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM fortunewheelclients' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/fortunewheelclients.php';

?>