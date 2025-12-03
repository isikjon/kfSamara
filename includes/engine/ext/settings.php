<?php

	class SettingsController extends SettingsBaseController {

		public function byCodeGet($data, $isall = false) {
			$code = is_string($data) ? $data : (isset($data['code']) ? $data['code'] : null);
			if (is_null($code)) {
				Logs::add('Code not set', 'settings.byCodeGet');
				return null;
			}
			$res = $this->controller->byCodeGet($code, $isall);
			if (is_null($res)) {
				Logs::add(sprintf('Setting not found. Code: %s', $code), 'settings.byCodeGet');
				return null;
			}
			Logs::add(null);
			return $res;
		}

		public function byCodeAllGet($data) {
			return $this->byCodeGet($data, true);
		}

		public function byCodeAreaGet($data) {
			$code = isset($data['code']) ? $data['code'] : null;
			$areaId = isset($data['areaId']) ? (int)$data['areaId'] : 0;
			if (is_null($code)) {
				Logs::add('Code not set', 'settings.byCodeAreaGet');
				return null;
			}
			if ($areaId === 0) {
				Logs::add('AreaId not set', 'settings.byCodeAreaGet');
				return null;
			}
			$res = $this->controller->byCodeAreaGet($code, $areaId);
			if (is_null($res)) {
				Logs::add(sprintf('Setting not found. Code: %s', $code), 'settings.byCodeAreaGet');
				return null;
			}
			Logs::add(null);
			return $res;
		}

		public function valueUpdate($data) {
			$code = isset($data['code']) ? $data['code'] : null;
			$value = isset($data['value']) ? $data['value'] : null;
			if (is_null($code) || is_null($value)) {
				Logs::add('Code or value not set', 'settings.valueUpdate');
				return null;
			}
			$this->controller->valueUpdate($code, $value);
			Logs::add(null);
			return null;
		}

	}

?>
