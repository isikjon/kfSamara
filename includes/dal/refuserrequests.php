<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'refuserrequest.php';

	class RefuserrequestsBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM refuserrequests' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'refuserrequestInfo');
		}

		public function add(refuserrequestInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO refuserrequests ( RefUserId, Amount, Comment, Status, DateCreate ) VALUES ( ' . parent::value(isset($data->refUserId) ? $data->refUserId : NULL) . ', ' . parent::value(isset($data->amount) ? $data->amount : NULL) . ', ' . parent::quote(isset($data->comment) ? $data->comment : NULL) . ', ' . parent::value(isset($data->status) ? $data->status : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(refuserrequestInfo $data, $conditions) {
			$this->conn->prepare('UPDATE refuserrequests SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM refuserrequests' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/refuserrequests.php';

?>