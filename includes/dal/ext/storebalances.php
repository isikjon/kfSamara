<?php

	class Storebalances extends StorebalancesBase {

		public function update(storebalancInfo $storebalancInfo, $conditions) {
			$this->conn->prepare(sprintf('INSERT INTO storebalances (StoreId, IngredientId, IngredientName, CardId, CardName, Quantity, MeasureType) VALUES (%s, %s, "%s", %s, "%s", %s, %s) ON DUPLICATE KEY UPDATE Quantity = Quantity + %s', $storebalancInfo->storeId, $storebalancInfo->ingredientId === 0 ? 'NULL' : $storebalancInfo->ingredientId, $storebalancInfo->ingredientName, $storebalancInfo->cardId === 0 ? 'NULL' : $storebalancInfo->cardId, $storebalancInfo->cardName, $storebalancInfo->quantity, $storebalancInfo->measureType, $storebalancInfo->quantity))->execute();
		}

	}

?>