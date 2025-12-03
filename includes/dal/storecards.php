<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'storecard.php';

	class StorecardsBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM storecards' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'storecardInfo');
		}

		public function add(storecardInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO storecards ( ProductId, ProductName, Portion, Quantity, Brutto, Netto, MeasureType, DefaultCount, MinimumCount, Price, Type, DateCreate ) VALUES ( ' . parent::value(isset($data->productId) ? $data->productId : NULL) . ', ' . parent::quote(isset($data->productName) ? $data->productName : NULL) . ', ' . parent::value(isset($data->portion) ? $data->portion : NULL) . ', ' . parent::value(isset($data->quantity) ? $data->quantity : NULL) . ', ' . parent::value(isset($data->brutto) ? $data->brutto : NULL) . ', ' . parent::value(isset($data->netto) ? $data->netto : NULL) . ', ' . parent::value(isset($data->measureType) ? $data->measureType : NULL) . ', ' . parent::value(isset($data->defaultCount) ? $data->defaultCount : NULL) . ', ' . parent::value(isset($data->minimumCount) ? $data->minimumCount : NULL) . ', ' . parent::value(isset($data->price) ? $data->price : NULL) . ', ' . parent::value(isset($data->type) ? $data->type : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(storecardInfo $data, $conditions) {
			$this->conn->prepare('UPDATE storecards SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM storecards' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/storecards.php';

?>