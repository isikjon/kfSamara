<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'content.php';

	class ContentsBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM contents' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'contentInfo');
		}

		public function add(contentInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO contents ( Link, Name, Content, SortOrder ) VALUES ( ' . parent::quote(isset($data->link) ? $data->link : NULL) . ', ' . parent::quote(isset($data->name) ? $data->name : NULL) . ', ' . parent::quote(isset($data->content) ? $data->content : NULL) . ', ' . parent::value(isset($data->sortOrder) ? $data->sortOrder : NULL) . ' )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(contentInfo $data, $conditions) {
			$this->conn->prepare('UPDATE contents SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM contents' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/contents.php';

?>