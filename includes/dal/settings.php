<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'setting.php';

	class SettingsBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM settings' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'settingInfo');
		}

		public function add(settingInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO settings ( AreaId, Name, Code, Value, IsSecret ) VALUES ( ' . parent::value(isset($data->areaId) ? $data->areaId : NULL) . ', ' . parent::quote(isset($data->name) ? $data->name : NULL) . ', ' . parent::quote(isset($data->code) ? $data->code : NULL) . ', ' . parent::quote(isset($data->value) ? $data->value : NULL) . ', ' . parent::value(isset($data->isSecret) ? $data->isSecret : NULL) . ' )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(settingInfo $data, $conditions) {
			$this->conn->prepare('UPDATE settings SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM settings' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/settings.php';

?>