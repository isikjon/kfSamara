<?php

	class Settings extends SettingsBase {

		public function byCodeGet($code, $isall = false) {
			$stmt = $this->conn->prepare(sprintf('SELECT * FROM settings WHERE Code = "%s"', $code));
			$stmt->execute();
			return parent::set($stmt, $isall, 'settingInfo');
		}

		public function byCodeAreaGet($code, $areaId) {
			$stmt = $this->conn->prepare(sprintf('SELECT * FROM settings WHERE Code = "%s" AND AreaId = %s', $code, $areaId));
			$stmt->execute();
			return parent::set($stmt, false, 'settingInfo');
		}

		public function valueUpdate($code, $value) {
			$this->conn->prepare(sprintf('UPDATE settings SET Value = "%s" WHERE Code = "%s"', $value, $code))->execute();
		}

	}

?>