<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'refpromo.php';

	class RefpromosBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM refpromos' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'refpromoInfo');
		}

		public function add(refpromoInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO refpromos ( Path, DateCreate ) VALUES ( ' . parent::quote(isset($data->path) ? $data->path : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(refpromoInfo $data, $conditions) {
			$this->conn->prepare('UPDATE refpromos SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM refpromos' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/refpromos.php';

?>