<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'ad.php';

	class AdsBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM ads' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'adInfo');
		}

		public function add(adInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO ads ( Link, Name, Content ) VALUES ( ' . parent::quote(isset($data->link) ? $data->link : NULL) . ', ' . parent::quote(isset($data->name) ? $data->name : NULL) . ', ' . parent::quote(isset($data->content) ? $data->content : NULL) . ' )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(adInfo $data, $conditions) {
			$this->conn->prepare('UPDATE ads SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM ads' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/ads.php';

?>