<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'pag.php';

	class PagesBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM pages' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'pagInfo');
		}

		public function add(pagInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO pages ( Link, Title, Description, Keywords, Content, IsSimple, DateCreate ) VALUES ( ' . parent::quote(isset($data->link) ? $data->link : NULL) . ', ' . parent::quote(isset($data->title) ? $data->title : NULL) . ', ' . parent::quote(isset($data->description) ? $data->description : NULL) . ', ' . parent::quote(isset($data->keywords) ? $data->keywords : NULL) . ', ' . parent::quote(isset($data->content) ? $data->content : NULL) . ', ' . parent::value(isset($data->isSimple) ? $data->isSimple : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(pagInfo $data, $conditions) {
			$this->conn->prepare('UPDATE pages SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM pages' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/pages.php';

?>