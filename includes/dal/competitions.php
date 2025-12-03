<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'competition.php';

	class CompetitionsBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM competitions' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'competitionInfo');
		}

		public function add(competitionInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO competitions ( UserId, Name, Type, Discount, RankType, TopUp, Offline, Status, DateCreate ) VALUES ( ' . parent::value(isset($data->userId) ? $data->userId : NULL) . ', ' . parent::quote(isset($data->name) ? $data->name : NULL) . ', ' . parent::value(isset($data->type) ? $data->type : NULL) . ', ' . parent::value(isset($data->discount) ? $data->discount : NULL) . ', ' . parent::value(isset($data->rankType) ? $data->rankType : NULL) . ', ' . parent::value(isset($data->topUp) ? $data->topUp : NULL) . ', ' . parent::quote(isset($data->offline) ? $data->offline : NULL) . ', ' . parent::value(isset($data->status) ? $data->status : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(competitionInfo $data, $conditions) {
			$this->conn->prepare('UPDATE competitions SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM competitions' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/competitions.php';

?>