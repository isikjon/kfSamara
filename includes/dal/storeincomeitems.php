<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'storeincomeitem.php';

	class StoreincomeitemsBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM storeincomeitems' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'storeincomeitemInfo');
		}

		public function add(storeincomeitemInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO storeincomeitems ( IncomeId, IngredientId, IngredientName, ExtCardId, ExtCardName, ProvisorId, ProvisorName, Quantity, MeasureType, Price, DateCreate ) VALUES ( ' . parent::value(isset($data->incomeId) ? $data->incomeId : NULL) . ', ' . parent::value(isset($data->ingredientId) ? $data->ingredientId : NULL) . ', ' . parent::quote(isset($data->ingredientName) ? $data->ingredientName : NULL) . ', ' . parent::value(isset($data->extCardId) ? $data->extCardId : NULL) . ', ' . parent::quote(isset($data->extCardName) ? $data->extCardName : NULL) . ', ' . parent::value(isset($data->provisorId) ? $data->provisorId : NULL) . ', ' . parent::quote(isset($data->provisorName) ? $data->provisorName : NULL) . ', ' . parent::value(isset($data->quantity) ? $data->quantity : NULL) . ', ' . parent::value(isset($data->measureType) ? $data->measureType : NULL) . ', ' . parent::value(isset($data->price) ? $data->price : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(storeincomeitemInfo $data, $conditions) {
			$this->conn->prepare('UPDATE storeincomeitems SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM storeincomeitems' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/storeincomeitems.php';

?>