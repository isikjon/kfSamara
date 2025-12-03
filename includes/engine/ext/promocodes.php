<?php

	class PromocodesController extends PromocodesBaseController {

		public function byIdGet($id) {
			$res = $this->controller->byIdGet($id);
			Logs::add(null);
			return $res;
		}

		public function activeGet() {
			$res = parent::get();
			$promos = array();
			$now = time();
			for ($i = 0, $j = sizeof($res); $i < $j; $i++) {
				$isactive = true;
				$item = $res[$i];
				if ($item->count > 0) $isactive = $item->total < $item->count;
				if ($isactive && $item->dateTill > 0) $isactive = $item->dateTill > $now;
				if ($isactive) array_push($promos, $item);
			}
			Logs::add(null);
			return sizeof($promos) > 0 ? $promos : null;
		}

		public function check($data) {
			$promo = null;
			$code = isset($data['code']) ? $data['code'] : null;
			if (is_null($code)) return $promo;
			$res = self::activeGet();
			if (is_null($res)) return null;
			for ($i = 0, $j = sizeof($res); $i < $j; $i++) {
				if (mb_strtolower($code) === mb_strtolower($res[$i]->code)) {
					$promo = promocodInfo::create($res[$i]->id, null, $res[$i]->code, $res[$i]->name, $res[$i]->discount, $res[$i]->discountPercent);
					$promo = (object)array_filter((array)$promo);
					break;
				}
			}
			Logs::add(null);
			return $promo;
		}

	}

?>