<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'clientpromocod.php';

	class ClientpromocodesBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM clientpromocodes' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'clientpromocodInfo');
		}

		public function add(clientpromocodInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO clientpromocodes ( ClientId, OrderId, Code, Discount, Type, Status, Count, Target, Description, DateTill, DateCreate ) VALUES ( ' . parent::value(isset($data->clientId) ? $data->clientId : NULL) . ', ' . parent::value(isset($data->orderId) ? $data->orderId : NULL) . ', ' . parent::quote(isset($data->code) ? $data->code : NULL) . ', ' . parent::value(isset($data->discount) ? $data->discount : NULL) . ', ' . parent::value(isset($data->type) ? $data->type : NULL) . ', ' . parent::value(isset($data->status) ? $data->status : NULL) . ', ' . parent::value(isset($data->count) ? $data->count : NULL) . ', ' . parent::value(isset($data->target) ? $data->target : NULL) . ', ' . parent::quote(isset($data->description) ? $data->description : NULL) . ', ' . parent::value(isset($data->dateTill) ? $data->dateTill : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(clientpromocodInfo $data, $conditions) {
			$this->conn->prepare('UPDATE clientpromocodes SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM clientpromocodes' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/clientpromocodes.php';

?>