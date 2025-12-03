<?php

	class Clientscriptproductsitems extends ClientscriptproductsitemsBase {

		public function byIdGetAll($id) {
			$stmt = $this->conn->prepare('SELECT * FROM clientscriptproductsitems WHERE ClientScriptProductsId = ' . $id);
			$stmt->execute();
			return parent::set($stmt, true, 'clientscriptproductsitemInfo');
		}

	}

?>