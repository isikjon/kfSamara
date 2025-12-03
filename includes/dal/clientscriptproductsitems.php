<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'clientscriptproductsitem.php';

	class ClientscriptproductsitemsBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM clientscriptproductsitems' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'clientscriptproductsitemInfo');
		}

		public function add(clientscriptproductsitemInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO clientscriptproductsitems ( ClientScriptProductsId, ProductId, ProductName ) VALUES ( ' . parent::value(isset($data->clientScriptProductsId) ? $data->clientScriptProductsId : NULL) . ', ' . parent::value(isset($data->productId) ? $data->productId : NULL) . ', ' . parent::quote(isset($data->productName) ? $data->productName : NULL) . ' )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(clientscriptproductsitemInfo $data, $conditions) {
			$this->conn->prepare('UPDATE clientscriptproductsitems SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM clientscriptproductsitems' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/clientscriptproductsitems.php';

?>