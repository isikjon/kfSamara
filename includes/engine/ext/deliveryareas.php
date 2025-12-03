<?php

	require_once __ENGINE			. 'areas.php';
	require_once __ENGINE			. 'settings.php';

	require_once __ENUMS			. 'commonstatus.php';

	class DeliveryareasController extends DeliveryareasBaseController {

		public function byAreaGet($data) {
			$area = null;
			$res = parent::get();
			$latitude = isset($data['latitude']) ? $data['latitude'] : 0;
			$longitude = isset($data['longitude']) ? $data['longitude'] : 0;
			for ($i = 0, $j = sizeof($res); $i < $j; $i++) {
				if ($res[$i]->status === CommonStatusEnum::ACTIVE) {
					if (empty($res[$i]->area)) continue;
					$json = json_decode($res[$i]->area)[0];
					if (geo::byAreaGet($json, $latitude, $longitude)) {
						$area = $res[$i];
						break;
					}
				}
			}
			Logs::add(null);
			return $area;
		}
		
		public function byAreaDefaultGet($data) {
			$defAreaId = 1;
			$settings = new SettingsController($this->conn, 'settings');
			$settingsAll = $settings->get();
			$areaInfo = $this->areaGet($data);
			if ($areaInfo === null) $areaInfo = areaInfo::create($defAreaId, null, null, $this->settingGet('delivery-address', $settingsAll));
			$res = $this->byAreaGet($data);
			$alwaysPaid = (int)$this->settingGet('delivery-always-paid', $settingsAll);
			$minAmount = (int)$this->settingGet('order-amount-free', $settingsAll);
			if (is_null($res)) {
				$priceFree = (int)$this->settingGet('delivery-amount-free', $settingsAll);
				$deliveryCost = (int)$this->settingGet('delivery-cost', $settingsAll);
				$res = deliveryareaInfo::create(1, $areaInfo->address, null, null, $deliveryCost, $priceFree, $minAmount, $alwaysPaid);
			} else $res = deliveryareaInfo::create($areaInfo->id, $areaInfo->address, null, null, $res->price, $res->priceFree, $res->minimumAmount, $res->alwaysPaid);
			$res = (object)array_filter((array)$res);
			if (!isset($res->alwaysPaid)) $res->alwaysPaid = $alwaysPaid;
			if (!isset($res->minimumAmount)) $res->minimumAmount = $minAmount;
			Logs::add(null);
			return $res;
		}

		private function settingGet($code, $settings) {
			foreach ($settings as $s) {
				if ($s->code === $code) return $s->value;
			}
			return null;
		}

		private function areaGet($data) {
			$areas = new AreasController($this->conn, 'areas');
			return $areas->byAreaGet($data);
		}

	}

?>