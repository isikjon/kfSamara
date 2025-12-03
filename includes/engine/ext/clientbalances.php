<?php

	class ClientbalancesController extends ClientbalancesBaseController {

		public function byIdGet($id) {
			$res = $this->controller->byIdGet($id);
			Logs::add(null);
			return $res;
		}

	}

?>