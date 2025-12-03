<?php

	class CookordersController extends CookordersBaseController {

		public function monthStatisticGet($data) {
			$areaId = $data['areaId'];
			$startDate = strtotime(date('Y-m-01'));
			$endDate = strtotime(date('Y-m-t'));
			$res = $this->controller->monthStatisticGet($areaId, $startDate, $endDate);
			Logs::add(null);
			return $res;
		}

	}

?>