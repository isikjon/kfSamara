<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'deliveryarea.php';

	class DeliveryareasBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM deliveryareas' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'deliveryareaInfo');
		}

		public function add(deliveryareaInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO deliveryareas ( Name, Description, Area, Price, PriceFree, MinimumAmount, AlwaysPaid, Status, DateCreate ) VALUES ( ' . parent::quote(isset($data->name) ? $data->name : NULL) . ', ' . parent::quote(isset($data->description) ? $data->description : NULL) . ', ' . parent::quote(isset($data->area) ? $data->area : NULL) . ', ' . parent::value(isset($data->price) ? $data->price : NULL) . ', ' . parent::value(isset($data->priceFree) ? $data->priceFree : NULL) . ', ' . parent::value(isset($data->minimumAmount) ? $data->minimumAmount : NULL) . ', ' . parent::value(isset($data->alwaysPaid) ? $data->alwaysPaid : NULL) . ', ' . parent::value(isset($data->status) ? $data->status : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(deliveryareaInfo $data, $conditions) {
			$this->conn->prepare('UPDATE deliveryareas SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM deliveryareas' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/deliveryareas.php';

?>