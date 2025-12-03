<?php

	class ClientscriptproductsitemsController extends ClientscriptproductsitemsBaseController {

		public function byIdGetAll($id) {
			$res = $this->controller->byIdGetAll($id);
			Logs::add(null);
			return $res;
		}

	}

?>