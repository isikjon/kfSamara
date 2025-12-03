<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'promocod.php';

	class PromocodesBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM promocodes' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'promocodInfo');
		}

		public function add(promocodInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO promocodes ( UserId, Code, Name, Discount, DiscountPercent, Count, Total, DateTill, DateCreate ) VALUES ( ' . parent::value(isset($data->userId) ? $data->userId : NULL) . ', ' . parent::quote(isset($data->code) ? $data->code : NULL) . ', ' . parent::quote(isset($data->name) ? $data->name : NULL) . ', ' . parent::value(isset($data->discount) ? $data->discount : NULL) . ', ' . parent::value(isset($data->discountPercent) ? $data->discountPercent : NULL) . ', ' . parent::value(isset($data->count) ? $data->count : NULL) . ', ' . parent::value(isset($data->total) ? $data->total : NULL) . ', ' . parent::value(isset($data->dateTill) ? $data->dateTill : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(promocodInfo $data, $conditions) {
			$this->conn->prepare('UPDATE promocodes SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM promocodes' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/promocodes.php';

?>