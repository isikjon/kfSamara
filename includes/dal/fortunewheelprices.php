<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'fortunewheelpric.php';

	class FortunewheelpricesBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM fortunewheelprices' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'fortunewheelpricInfo');
		}

		public function add(fortunewheelpricInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO fortunewheelprices ( Price, DateCreate ) VALUES ( ' . parent::value(isset($data->price) ? $data->price : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(fortunewheelpricInfo $data, $conditions) {
			$this->conn->prepare('UPDATE fortunewheelprices SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM fortunewheelprices' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/fortunewheelprices.php';

?>