<?php

	class Clientscriptproducts extends ClientscriptproductsBase {

		public function byIdGet($id) {
			$stmt = $this->conn->prepare('SELECT * FROM clientscriptproducts WHERE Id = ' . $id);
			$stmt->execute();
			return parent::set($stmt, false, 'clientscriptproductInfo');
		}

	}

?>