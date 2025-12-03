<?php

	class Cookorders extends CookordersBase {

		public function monthStatisticGet($areaId, $startDate, $endDate) {
			$stmt = $this->conn->prepare(sprintf('SELECT * FROM cookorders WHERE AreaId = %s AND DateCreate > %s AND DateCreate < %s', $areaId, $startDate, $endDate));
			$stmt->execute();
			return parent::set($stmt, true, 'cookorderInfo');
		}

	}

?>