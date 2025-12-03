<?php

	require_once __ENGINE		. 'orders.php';
	require_once __ENGINE		. 'orderitems.php';
	require_once __ENGINE		. 'storestores.php';
	require_once __ENGINE		. 'storecards.php';
	require_once __ENGINE		. 'storecarditems.php';

	require_once __ENUMS		. 'measuretype.php';

	class StorebalancesController extends StorebalancesBaseController {

		public function update($data = null) {
			$storeId = $data['storeId'];
			foreach ($data['items'] as $i) {
				$sbInfo = new storebalancInfo($i, true);
				$sbInfo->storeId = $storeId;
				$this->updateSingle($sbInfo);
			}
		}

		public function updateSingle($item) {
			$this->controller->update($item, null);
		}

		public function sell($data) {
			$orderId = $data['orderId'];
			$storeId = 0;
			$commonStoreId = 0;
			$orders = new OrdersController($this->conn, 'orders');
			$order = $orders->get(baseInfo::create(null, array(baseConditionInfo::create('id', $orderId))));
			if (sizeof($order) === 0) {
				Logs::add("StoreBalances.Sell. Order not found. OrderID: $orderId");
				return null;
			}
			$order = $order[0];
			$stores = new StoreStoresController($this->conn, 'storestores');
			$store = $stores->get();
			for ($i = 0, $j = sizeof($store); $i < $j; $i++) {
				if ($store[$i]->areaId === 0) $commonStoreId = $store[$i]->id;
				if ($store[$i]->areaId === $order->areaId) $storeId = $store[$i]->id;
			}
			$orderitems = new OrderItemsController($this->conn, 'orderitems');
			$res = $orderitems->get(baseInfo::create(null, array(baseConditionInfo::create('orderId', $order->id))));
			$storecards = new StoreCardsController($this->conn, 'storecards');
			$storecarditems = new StoreCardItemsController($this->conn, 'storecarditems');
			$items = array();
			for ($i = 0, $j = sizeof($res); $i < $j; $i++) {
				$card = $storecards->get(baseInfo::create(null, array(baseConditionInfo::create('productId', $res[$i]->productId))));
				if (sizeof($card)) {
					$card = $card[0];
					$itms = $storecarditems->get(baseInfo::create(null, array(baseConditionInfo::create('cardId', $card->id))));
					$list = array_map(function($item) use ($card) {
						$item->iscount = $card->quantity !== 0;
						return $item;
					}, $itms);
					$items = array_merge($items, $list);
				}
			}
			for ($i = 0, $j = sizeof($items); $i < $j; $i++) {
				$quantity = $items[$i]->iscount ? $items[$i]->brutto : $items[$i]->brutto / 1000;
				$measureType = $items[$i]->iscount ? MeasureTypeEnum::PIECES : MeasureTypeEnum::KILOGRAM;
				$this->updateSingle(storebalancInfo::create(0, $storeId, $items[$i]->ingredientId, $items[$i]->ingredientName, $items[$i]->extCardId, $items[$i]->extCardName, -$quantity, $measureType));
				if ($commonStoreId !== 0)
					$this->updateSingle(storebalancInfo::create(0, $commonStoreId, $items[$i]->ingredientId, $items[$i]->ingredientName, $items[$i]->extCardId, $items[$i]->extCardName, -$quantity, $measureType));
			}
		}

	}

?>