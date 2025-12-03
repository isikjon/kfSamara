<?php

	require_once __ENGINE		. 'lotteryclients.php';

	require_once __ENUMS		. 'lotterystatus.php';

	class LotteriesController extends LotteriesBaseController {

		public function byIdGet($id) {
			$res = $this->controller->byIdGet($id);
			Logs::add(null);
			return $res;
		}

		public function check($clientId) {
			$now = time();
			$day = 60 * 60 * 24;
			$res = parent::get(array('conditions' => array(array('k' => 'status', 'v' => LotteryStatusEnum::FINISH)), 'orders' => array(array('k' => 'id', 'isd' => BaseOrderTypeEnum::DESC)), 'limits' => array(1)));
			if ($res && sizeof($res)) {
				$info = $res[0];
				if ($info->dateTill + $day * 14 >= $now) {
					$lotteryclients = new LotteryClientsController($this->conn, 'lotteryclients');
					$res = $lotteryclients->get(array('conditions' => array(array('k' => 'clientId', 'v' => $clientId),array('k' => 'isWinner', 'v' => 1))));
					return $res && sizeof($res) ? $info : null;
				}
			}
			return null;
		}

		public function lastWinnerGet() {
			$res = $this->controller->lastGet();
			if ($res) {
				$info = $res;
				$lotteryclients = new LotteryClientsController($this->conn, 'lotteryclients');
				$res = $lotteryclients->get(array('conditions' => array(array('k' => 'lotteryId', 'v' => $info->id),array('k' => 'isWinner', 'v' => 1))));
				return $res && sizeof($res) ? $info : null;
			}
			return null;
		}

	}

?>