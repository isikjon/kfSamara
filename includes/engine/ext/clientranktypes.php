<?php

	class ClientranktypesController extends ClientranktypesBaseController {

		public function byIdGet($id) {
			$res = $this->controller->byIdGet($id);
			Logs::add(null);
			return $res;
		}

	}

?>