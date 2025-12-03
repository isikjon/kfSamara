<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'storerequest.php';

	class StorerequestsBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM storerequests' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'storerequestInfo');
		}

		public function add(storerequestInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO storerequests ( StoreId, UserId, SectionId, SectionName, ProvisorId, ProvisorName, UserName, Type, Status, DateCreate ) VALUES ( ' . parent::value(isset($data->storeId) ? $data->storeId : NULL) . ', ' . parent::value(isset($data->userId) ? $data->userId : NULL) . ', ' . parent::value(isset($data->sectionId) ? $data->sectionId : NULL) . ', ' . parent::quote(isset($data->sectionName) ? $data->sectionName : NULL) . ', ' . parent::value(isset($data->provisorId) ? $data->provisorId : NULL) . ', ' . parent::quote(isset($data->provisorName) ? $data->provisorName : NULL) . ', ' . parent::quote(isset($data->userName) ? $data->userName : NULL) . ', ' . parent::value(isset($data->type) ? $data->type : NULL) . ', ' . parent::value(isset($data->status) ? $data->status : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(storerequestInfo $data, $conditions) {
			$this->conn->prepare('UPDATE storerequests SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM storerequests' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/storerequests.php';

?>