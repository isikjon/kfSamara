<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'category.php';

	class CategoriesBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM categories' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'categoryInfo');
		}

		public function add(categoryInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO categories ( Link, Name, Description, Image, Status, SortOrder ) VALUES ( ' . parent::quote(isset($data->link) ? $data->link : NULL) . ', ' . parent::quote(isset($data->name) ? $data->name : NULL) . ', ' . parent::quote(isset($data->description) ? $data->description : NULL) . ', ' . parent::quote(isset($data->image) ? $data->image : NULL) . ', ' . parent::value(isset($data->status) ? $data->status : NULL) . ', ' . parent::value(isset($data->sortOrder) ? $data->sortOrder : NULL) . ' )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(categoryInfo $data, $conditions) {
			$this->conn->prepare('UPDATE categories SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM categories' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/categories.php';

?>