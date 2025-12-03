<?php

	class categoryInfo {

		public $id, $link, $name, $description, $image, $status, $sortOrder;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->link = isset($data['link']) ? $data['link'] : null;
					$this->name = isset($data['name']) ? $data['name'] : null;
					$this->description = isset($data['description']) ? $data['description'] : null;
					$this->image = isset($data['image']) ? $data['image'] : null;
					$this->status = isset($data['status']) ? (int)$data['status'] : 0;
					$this->sortOrder = isset($data['sortOrder']) ? (int)$data['sortOrder'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->link = $data['Link'];
					$this->name = $data['Name'];
					$this->description = $data['Description'];
					$this->image = $data['Image'];
					$this->status = (int)$data['Status'];
					$this->sortOrder = (int)$data['SortOrder'];
				}
			}
			return $this;
		}

		public static function create($id, $link = null, $name = null, $description = null, $image = null, $status = null, $sortOrder = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->link = $link;
			$instance->name = $name;
			$instance->description = $description;
			$instance->image = $image;
			$instance->status = $status;
			$instance->sortOrder = $sortOrder;
			return $instance;
		}

	}

?>