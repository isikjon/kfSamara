<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'clientscriptproduct.php';

	class ClientscriptproductsBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM clientscriptproducts' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'clientscriptproductInfo');
		}

		public function add(clientscriptproductInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO clientscriptproducts ( Name, Image, ImageCover, IsSingle ) VALUES ( ' . parent::quote(isset($data->name) ? $data->name : NULL) . ', ' . parent::quote(isset($data->image) ? $data->image : NULL) . ', ' . parent::quote(isset($data->imageCover) ? $data->imageCover : NULL) . ', ' . parent::value(isset($data->isSingle) ? $data->isSingle : NULL) . ' )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(clientscriptproductInfo $data, $conditions) {
			$this->conn->prepare('UPDATE clientscriptproducts SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM clientscriptproducts' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/clientscriptproducts.php';

?>