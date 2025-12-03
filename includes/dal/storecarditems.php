<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'storecarditem.php';

	class StorecarditemsBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM storecarditems' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'storecarditemInfo');
		}

		public function add(storecarditemInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO storecarditems ( CardId, IngredientId, IngredientName, ExtCardId, ExtCardName, Brutto, Netto, Losses, Output, PriceKg, Price, DateCreate ) VALUES ( ' . parent::value(isset($data->cardId) ? $data->cardId : NULL) . ', ' . parent::value(isset($data->ingredientId) ? $data->ingredientId : NULL) . ', ' . parent::quote(isset($data->ingredientName) ? $data->ingredientName : NULL) . ', ' . parent::value(isset($data->extCardId) ? $data->extCardId : NULL) . ', ' . parent::quote(isset($data->extCardName) ? $data->extCardName : NULL) . ', ' . parent::value(isset($data->brutto) ? $data->brutto : NULL) . ', ' . parent::value(isset($data->netto) ? $data->netto : NULL) . ', ' . parent::value(isset($data->losses) ? $data->losses : NULL) . ', ' . parent::value(isset($data->output) ? $data->output : NULL) . ', ' . parent::value(isset($data->priceKg) ? $data->priceKg : NULL) . ', ' . parent::value(isset($data->price) ? $data->price : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(storecarditemInfo $data, $conditions) {
			$this->conn->prepare('UPDATE storecarditems SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM storecarditems' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/storecarditems.php';

?>