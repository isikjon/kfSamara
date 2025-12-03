<?php

	class DayshiftsController extends DayshiftsBaseController {

		public function activeGet() {
			$res = $this->controller->activeGet();
			Logs::add(null);
			return $res;
		}

		public function lastInActiveGet($areaId) {
			$res = $this->controller->lastInActiveGet($areaId);
			Logs::add(null);
			return $res;
		}

	}

?>