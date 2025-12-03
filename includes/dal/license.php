<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'license.php';

	class LicenseBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM license' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'licenseInfo');
		}

	}

	require_once 'ext/license.php';

?>