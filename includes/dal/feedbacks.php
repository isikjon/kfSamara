<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'feedback.php';

	class FeedbacksBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM feedbacks' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'feedbackInfo');
		}

		public function add(feedbackInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO feedbacks ( ClientId, Name, Contact, Message, IsAdmin, DateCreate ) VALUES ( ' . parent::value(isset($data->clientId) ? $data->clientId : NULL) . ', ' . parent::quote(isset($data->name) ? $data->name : NULL) . ', ' . parent::quote(isset($data->contact) ? $data->contact : NULL) . ', ' . parent::quote(isset($data->message) ? $data->message : NULL) . ', ' . parent::value(isset($data->isAdmin) ? $data->isAdmin : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(feedbackInfo $data, $conditions) {
			$this->conn->prepare('UPDATE feedbacks SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM feedbacks' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/feedbacks.php';

?>