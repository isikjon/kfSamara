<?php

	class ClientscriptproductsController extends ClientscriptproductsBaseController {

		public function byIdGet($id) {
			$res = $this->controller->byIdGet($id);
			Logs::add(null);
			return $res;
		}

	}

?>