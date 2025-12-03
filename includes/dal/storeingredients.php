<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'storeingredient.php';

	class StoreingredientsBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM storeingredients' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'storeingredientInfo');
		}

		public function add(storeingredientInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO storeingredients ( Name, Description, Price, MeasureType, DefaultCount, MinimumCount, DateCreate ) VALUES ( ' . parent::quote(isset($data->name) ? $data->name : NULL) . ', ' . parent::quote(isset($data->description) ? $data->description : NULL) . ', ' . parent::value(isset($data->price) ? $data->price : NULL) . ', ' . parent::value(isset($data->measureType) ? $data->measureType : NULL) . ', ' . parent::value(isset($data->defaultCount) ? $data->defaultCount : NULL) . ', ' . parent::value(isset($data->minimumCount) ? $data->minimumCount : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(storeingredientInfo $data, $conditions) {
			$this->conn->prepare('UPDATE storeingredients SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM storeingredients' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/storeingredients.php';

?>