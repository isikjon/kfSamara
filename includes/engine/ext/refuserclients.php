<?php

	class RefuserclientsController extends RefuserclientsBaseController {

		public function byIdGet($id) {
			$res = $this->controller->byIdGet($id);
			Logs::add(null);
			return $res;
		}

		public function byRefIdGet($id) {
			$res = $this->controller->byRefIdGet($id);
			Logs::add(null);
			return $res;
		}

	}

?>