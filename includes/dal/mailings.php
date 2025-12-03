<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'mailing.php';

	class MailingsBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM mailings' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'mailingInfo');
		}

		public function add(mailingInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO mailings ( UserId, Name, Content, Type, DateCreate ) VALUES ( ' . parent::value(isset($data->userId) ? $data->userId : NULL) . ', ' . parent::quote(isset($data->name) ? $data->name : NULL) . ', ' . parent::quote(isset($data->content) ? $data->content : NULL) . ', ' . parent::value(isset($data->type) ? $data->type : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(mailingInfo $data, $conditions) {
			$this->conn->prepare('UPDATE mailings SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM mailings' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/mailings.php';

?>