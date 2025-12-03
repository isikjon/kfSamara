<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'productrelationitem.php';

	class ProductrelationitemsBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM productrelationitems' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'productrelationitemInfo');
		}

		public function add(productrelationitemInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO productrelationitems ( ProductRelationId, ProductId, ProductName ) VALUES ( ' . parent::value(isset($data->productRelationId) ? $data->productRelationId : NULL) . ', ' . parent::value(isset($data->productId) ? $data->productId : NULL) . ', ' . parent::quote(isset($data->productName) ? $data->productName : NULL) . ' )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(productrelationitemInfo $data, $conditions) {
			$this->conn->prepare('UPDATE productrelationitems SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM productrelationitems' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/productrelationitems.php';

?>