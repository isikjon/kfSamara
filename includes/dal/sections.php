<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'section.php';

	class SectionsBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM sections' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'sectionInfo');
		}

		public function add(sectionInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO sections ( Name, Description, Link, Image, ImageMobile, SortOrder, Status ) VALUES ( ' . parent::quote(isset($data->name) ? $data->name : NULL) . ', ' . parent::quote(isset($data->description) ? $data->description : NULL) . ', ' . parent::quote(isset($data->link) ? $data->link : NULL) . ', ' . parent::quote(isset($data->image) ? $data->image : NULL) . ', ' . parent::quote(isset($data->imageMobile) ? $data->imageMobile : NULL) . ', ' . parent::value(isset($data->sortOrder) ? $data->sortOrder : NULL) . ', ' . parent::value(isset($data->status) ? $data->status : NULL) . ' )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(sectionInfo $data, $conditions) {
			$this->conn->prepare('UPDATE sections SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM sections' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/sections.php';

?>