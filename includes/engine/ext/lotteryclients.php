<?php

	class LotteryclientsController extends LotteryclientsBaseController {

		public function byIdGet($id) {
			$res = $this->controller->byIdGet($id);
			Logs::add(null);
			return $res;
		}

		public function byClientIdGet($data) {
			$clientId = $data['clientId'];
			$lotteryId = $data['lotteryId'];
			$res = $this->controller->byClientIdGet($clientId, $lotteryId);
			Logs::add(null);
			return $res;
		}

		public function byLotteryIdGet($lotteryId) {
			$res = $this->controller->byLotteryIdGet($lotteryId);
			Logs::add(null);
			return $res;
		}

	}

?>