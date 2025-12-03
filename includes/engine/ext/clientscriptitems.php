<?php

	class ClientscriptitemsController extends ClientscriptitemsBaseController {

		public function byIdGetAll($id) {
			$res = $this->controller->byIdGetAll($id);
			Logs::add(null);
			return $res;
		}

	}

?>