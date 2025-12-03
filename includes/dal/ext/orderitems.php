<?php

	class Orderitems extends OrderitemsBase {

		public function byOrderIdGet($id) {
			$stmt = $this->conn->prepare('SELECT * FROM orderitems WHERE OrderId = ' . $id);
			$stmt->execute();
			return parent::set($stmt, true, 'orderitemInfo');
		}

	}

?>