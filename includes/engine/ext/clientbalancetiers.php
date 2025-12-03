<?php

	class ClientbalancetiersController extends ClientbalancetiersBaseController {

		public function byIdGet($id) {
			$res = $this->controller->byIdGet($id);
			Logs::add(null);
			return $res;
		}

	}

?>