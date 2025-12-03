<?php

	class storyInfo {

		public $id, $productId, $link, $title, $content, $imageAvatar, $imageCover, $status, $sortOrder, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->productId = isset($data['productId']) ? (int)$data['productId'] : 0;
					$this->link = isset($data['link']) ? $data['link'] : null;
					$this->title = isset($data['title']) ? $data['title'] : null;
					$this->content = isset($data['content']) ? $data['content'] : null;
					$this->imageAvatar = isset($data['imageAvatar']) ? $data['imageAvatar'] : null;
					$this->imageCover = isset($data['imageCover']) ? $data['imageCover'] : null;
					$this->status = isset($data['status']) ? (int)$data['status'] : 0;
					$this->sortOrder = isset($data['sortOrder']) ? (int)$data['sortOrder'] : 0;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->productId = (int)$data['ProductId'];
					$this->link = $data['Link'];
					$this->title = $data['Title'];
					$this->content = $data['Content'];
					$this->imageAvatar = $data['ImageAvatar'];
					$this->imageCover = $data['ImageCover'];
					$this->status = (int)$data['Status'];
					$this->sortOrder = (int)$data['SortOrder'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $productId = null, $link = null, $title = null, $content = null, $imageAvatar = null, $imageCover = null, $status = null, $sortOrder = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->productId = $productId;
			$instance->link = $link;
			$instance->title = $title;
			$instance->content = $content;
			$instance->imageAvatar = $imageAvatar;
			$instance->imageCover = $imageCover;
			$instance->status = $status;
			$instance->sortOrder = $sortOrder;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>