<?php

	require_once __ENUMS			. 'commonstatus.php';

	class AreasController extends AreasBaseController {

		public function byIdGet($id) {
			$res = $this->controller->byIdGet($id);
			Logs::add(null);
			return $res;
		}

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

	}

?>