<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'story.php';

	class StoriesBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM stories' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'storyInfo');
		}

		public function add(storyInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO stories ( ProductId, Link, Title, Content, ImageAvatar, ImageCover, Status, SortOrder, DateCreate ) VALUES ( ' . parent::value(isset($data->productId) ? $data->productId : NULL) . ', ' . parent::quote(isset($data->link) ? $data->link : NULL) . ', ' . parent::quote(isset($data->title) ? $data->title : NULL) . ', ' . parent::quote(isset($data->content) ? $data->content : NULL) . ', ' . parent::quote(isset($data->imageAvatar) ? $data->imageAvatar : NULL) . ', ' . parent::quote(isset($data->imageCover) ? $data->imageCover : NULL) . ', ' . parent::value(isset($data->status) ? $data->status : NULL) . ', ' . parent::value(isset($data->sortOrder) ? $data->sortOrder : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(storyInfo $data, $conditions) {
			$this->conn->prepare('UPDATE stories SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM stories' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/stories.php';

?>