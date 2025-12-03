<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'orderitem.php';

	class OrderitemsBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM orderitems' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'orderitemInfo');
		}

		public function add(orderitemInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO orderitems ( OrderId, SectionId, SectionName, ProductId, ProductName, Price, PriceDiscount, Discount, DiscountPercent, Measure, MeasureType, Quantity, Status, StatusCollect, DateCreate ) VALUES ( ' . parent::value(isset($data->orderId) ? $data->orderId : NULL) . ', ' . parent::value(isset($data->sectionId) ? $data->sectionId : NULL) . ', ' . parent::quote(isset($data->sectionName) ? $data->sectionName : NULL) . ', ' . parent::value(isset($data->productId) ? $data->productId : NULL) . ', ' . parent::quote(isset($data->productName) ? $data->productName : NULL) . ', ' . parent::value(isset($data->price) ? $data->price : NULL) . ', ' . parent::value(isset($data->priceDiscount) ? $data->priceDiscount : NULL) . ', ' . parent::value(isset($data->discount) ? $data->discount : NULL) . ', ' . parent::value(isset($data->discountPercent) ? $data->discountPercent : NULL) . ', ' . parent::quote(isset($data->measure) ? $data->measure : NULL) . ', ' . parent::quote(isset($data->measureType) ? $data->measureType : NULL) . ', ' . parent::value(isset($data->quantity) ? $data->quantity : NULL) . ', ' . parent::value(isset($data->status) ? $data->status : NULL) . ', ' . parent::value(isset($data->statusCollect) ? $data->statusCollect : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(orderitemInfo $data, $conditions) {
			$this->conn->prepare('UPDATE orderitems SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM orderitems' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/orderitems.php';

?>