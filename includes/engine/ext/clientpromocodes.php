<?php

	require_once __ENUMS		. 'commonstatus.php';

	class ClientpromocodesController extends ClientpromocodesBaseController {

		public function check($data) {
			$clientId = isset($data['clientId']) ? (int)$data['clientId'] : 0;
			$code = isset($data['code']) ? $data['code'] : null;
			$res = $this->controller->check($clientId, $code);
			Logs::add(null);
			return $res;
		}

		public function byIdGet($id) {
			$res = $this->controller->byIdGet($id);
			Logs::add(null);
			return $res;
		}

		public function getByClientId($clientId) {
			$res = $this->controller->getByClientId($clientId);
			Logs::add(null);
			return $res;
		}

		public function activeGet() {
			$res = parent::get();
			$promos = array();
			$now = time();
			for ($i = 0, $j = sizeof($res); $i < $j; $i++) {
				$item = $res[$i];
				if ($item->status === CommonStatusEnum::ACTIVE) {
					if ($item->dateTill === 0 || ($item->dateTill !== 0 && $item->dateTill > $now))
						array_push($promos, $item);
				}
			}
			Logs::add(null);
			return sizeof($promos) > 0 ? $promos : null;
		}

		public function checkPersonal($data) {
			$promo = null;
			$code = isset($data['code']) ? $data['code'] : null;
			if (is_null($code)) return $promo;
			$res = self::activeGet();
			if (is_null($res)) return null;
			for ($i = 0, $j = sizeof($res); $i < $j; $i++) {
				if (mb_strtolower($code) === mb_strtolower($res[$i]->code)) {
					$promo = clientpromocodInfo::create($res[$i]->id, $res[$i]->clientId, null, $res[$i]->code, $res[$i]->discount, $res[$i]->type);
					$promo = (object)array_filter((array)$promo);
					$promo->type = $res[$i]->type;
					break;
				}
			}
			Logs::add(null);
			return $promo;
		}

	}

?>