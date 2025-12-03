<?php

	class CourierstatusesController extends CourierstatusesBaseController {

		public function byUserIdsLastGet($ids) {
			$res = array();
			if ($ids !== null && sizeof($ids) > 0) {
				for ($i = 0, $j = sizeof($ids); $i < $j; $i++) {
					$r = $this->controller->byIdGet($ids[$i]);
					if ($r !== null) array_push($res, $r);
				}
			}
			Logs::add(null);
			return $res;
		}

	}

?>