<?php
	require_once __ENTITIES		. 'clientblacklist.php';

	class Clientblacklists extends ClientblacklistsBase {

		public function byPhoneGet($phone) {
			$stmt = $this->conn->prepare(sprintf('SELECT * FROM clientblacklists WHERE Phone = "%s"', $phone));
			$stmt->execute();	
			return parent::set($stmt, false, 'clientblacklistInfo');
		}
	}

?>