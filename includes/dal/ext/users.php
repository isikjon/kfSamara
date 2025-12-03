<?php

	class Users extends UsersBase {

		public function byIdGet($id) {
			$stmt = $this->conn->prepare('SELECT * FROM users WHERE Id = ' . $id);
			$stmt->execute();
			return parent::set($stmt, false, 'userInfo');
		}

		public function byPhoneGet($phone) {
			$stmt = $this->conn->prepare(sprintf('SELECT * FROM users WHERE Phone = "%s"', $phone));
			$stmt->execute();
			return parent::set($stmt, false, 'userInfo');
		}

		public function areaClear($id) {
			$this->conn->prepare(sprintf('UPDATE users SET AreaId = NULL WHERE Id = %s', $id))->execute();
		}

		public function areaSet($id, $areaId) {
			$this->conn->prepare(sprintf('UPDATE users SET AreaId = %s WHERE Id = %s', $areaId, $id))->execute();
		}

		public function onlineSet($id, $online) {
			$this->conn->prepare(sprintf('UPDATE users SET Online = %s WHERE Id = %s', $online, $id))->execute();
		}

	}

?>