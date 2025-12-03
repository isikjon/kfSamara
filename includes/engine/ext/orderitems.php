<?php

	class OrderitemsController extends OrderitemsBaseController {

		public function byOrderIdGet($id) {
			$res = $this->controller->byOrderIdGet($id);
			Logs::add(null);
			return $res;
		}

	}

?>