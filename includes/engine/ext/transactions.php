<?php

	class TransactionsController extends TransactionsBaseController {

		public function byIdGet($id) {
			$res = $this->controller->byIdGet($id);
			Logs::add(null);
			return $res;
		}

		public function byOrderIdGet($id) {
			$res = $this->controller->byOrderIdGet($id);
			Logs::add(null);
			return $res;
		}

		public function byExtIdGet($id) {
			$res = $this->controller->byExtIdGet($id);
			Logs::add(null);
			return $res;
		}

		public function byTargetIdGet($id, $type) {
			$res = $this->controller->byTargetIdGet($id, $type);
			Logs::add(null);
			return $res;
		}

	}

?>