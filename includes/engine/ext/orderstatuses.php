<?php

	class OrderstatusesController extends OrderstatusesBaseController {

		public function delayGet($id, $endDate) {
			$res = $this->controller->delayGet($id, $endDate);
			Logs::add(null);
			return $res;
		}

	}

?>