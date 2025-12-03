<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'promocodeclient.php';

	class PromocodeclientsBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM promocodeclients' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'promocodeclientInfo');
		}

		public function add(promocodeclientInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO promocodeclients ( PromoCodeId, Code, ClientId, ClientName, OrderId, Discount, DiscountPercent, DateCreate ) VALUES ( ' . parent::value(isset($data->promoCodeId) ? $data->promoCodeId : NULL) . ', ' . parent::quote(isset($data->code) ? $data->code : NULL) . ', ' . parent::value(isset($data->clientId) ? $data->clientId : NULL) . ', ' . parent::quote(isset($data->clientName) ? $data->clientName : NULL) . ', ' . parent::value(isset($data->orderId) ? $data->orderId : NULL) . ', ' . parent::value(isset($data->discount) ? $data->discount : NULL) . ', ' . parent::value(isset($data->discountPercent) ? $data->discountPercent : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(promocodeclientInfo $data, $conditions) {
			$this->conn->prepare('UPDATE promocodeclients SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM promocodeclients' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/promocodeclients.php';

?>