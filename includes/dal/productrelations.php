<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'productrelation.php';

	class ProductrelationsBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM productrelations' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'productrelationInfo');
		}

		public function add(productrelationInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO productrelations ( SectionId, SectionName ) VALUES ( ' . parent::value(isset($data->sectionId) ? $data->sectionId : NULL) . ', ' . parent::quote(isset($data->sectionName) ? $data->sectionName : NULL) . ' )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(productrelationInfo $data, $conditions) {
			$this->conn->prepare('UPDATE productrelations SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM productrelations' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/productrelations.php';

?>