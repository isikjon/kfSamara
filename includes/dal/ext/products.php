<?php

	class Products extends ProductsBase {

		public function byIdGet($id) {
			$stmt = $this->conn->prepare('SELECT * FROM products WHERE Id = ' . $id);
			$stmt->execute();
			return parent::set($stmt, false, 'productInfo');
		}

		public function byIdsGet($ids) {
			$stmt = $this->conn->prepare(sprintf('SELECT * FROM products WHERE Id IN (%s)', implode(',', $ids)));
			$stmt->execute();
			return parent::set($stmt, true, 'productInfo');
		}

	}

?>