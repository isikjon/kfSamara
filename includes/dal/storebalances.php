<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'storebalanc.php';

	class StorebalancesBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM storebalances' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'storebalancInfo');
		}

		public function add(storebalancInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO storebalances ( StoreId, IngredientId, IngredientName, CardId, CardName, Quantity, MeasureType ) VALUES ( ' . parent::value(isset($data->storeId) ? $data->storeId : NULL) . ', ' . parent::value(isset($data->ingredientId) ? $data->ingredientId : NULL) . ', ' . parent::quote(isset($data->ingredientName) ? $data->ingredientName : NULL) . ', ' . parent::value(isset($data->cardId) ? $data->cardId : NULL) . ', ' . parent::quote(isset($data->cardName) ? $data->cardName : NULL) . ', ' . parent::value(isset($data->quantity) ? $data->quantity : NULL) . ', ' . parent::value(isset($data->measureType) ? $data->measureType : NULL) . ' )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(storebalancInfo $data, $conditions) {
			$this->conn->prepare('UPDATE storebalances SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM storebalances' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/storebalances.php';

?>