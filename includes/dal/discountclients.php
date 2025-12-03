<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'discountclient.php';

	class DiscountclientsBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM discountclients' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'discountclientInfo');
		}

		public function add(discountclientInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO discountclients ( DiscountId, ClientId, ClientName, OrderId, Discount, DiscountPercent, DateCreate ) VALUES ( ' . parent::value(isset($data->discountId) ? $data->discountId : NULL) . ', ' . parent::value(isset($data->clientId) ? $data->clientId : NULL) . ', ' . parent::quote(isset($data->clientName) ? $data->clientName : NULL) . ', ' . parent::value(isset($data->orderId) ? $data->orderId : NULL) . ', ' . parent::value(isset($data->discount) ? $data->discount : NULL) . ', ' . parent::value(isset($data->discountPercent) ? $data->discountPercent : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(discountclientInfo $data, $conditions) {
			$this->conn->prepare('UPDATE discountclients SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM discountclients' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/discountclients.php';

?>