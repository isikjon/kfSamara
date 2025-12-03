<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'pagestatic.php';

	class PagestaticsBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM pagestatics' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'pagestaticInfo');
		}

		public function add(pagestaticInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO pagestatics ( Title, Description, Content, DateStart, DateEnd, IsBlock, Status ) VALUES ( ' . parent::quote(isset($data->title) ? $data->title : NULL) . ', ' . parent::quote(isset($data->description) ? $data->description : NULL) . ', ' . parent::quote(isset($data->content) ? $data->content : NULL) . ', ' . parent::value(isset($data->dateStart) ? $data->dateStart : NULL) . ', ' . parent::value(isset($data->dateEnd) ? $data->dateEnd : NULL) . ', ' . parent::value(isset($data->isBlock) ? $data->isBlock : NULL) . ', ' . parent::value(isset($data->status) ? $data->status : NULL) . ' )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(pagestaticInfo $data, $conditions) {
			$this->conn->prepare('UPDATE pagestatics SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM pagestatics' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/pagestatics.php';

?>