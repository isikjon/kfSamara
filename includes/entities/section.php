<?php

	class sectionInfo {

		public $id, $name, $description, $link, $image, $imageMobile, $sortOrder, $status;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->name = isset($data['name']) ? $data['name'] : null;
					$this->description = isset($data['description']) ? $data['description'] : null;
					$this->link = isset($data['link']) ? $data['link'] : null;
					$this->image = isset($data['image']) ? $data['image'] : null;
					$this->imageMobile = isset($data['imageMobile']) ? $data['imageMobile'] : null;
					$this->sortOrder = isset($data['sortOrder']) ? (int)$data['sortOrder'] : 0;
					$this->status = isset($data['status']) ? (int)$data['status'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->name = $data['Name'];
					$this->description = $data['Description'];
					$this->link = $data['Link'];
					$this->image = $data['Image'];
					$this->imageMobile = $data['ImageMobile'];
					$this->sortOrder = (int)$data['SortOrder'];
					$this->status = (int)$data['Status'];
				}
			}
			return $this;
		}

		public static function create($id, $name = null, $description = null, $link = null, $image = null, $imageMobile = null, $sortOrder = null, $status = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->name = $name;
			$instance->description = $description;
			$instance->link = $link;
			$instance->image = $image;
			$instance->imageMobile = $imageMobile;
			$instance->sortOrder = $sortOrder;
			$instance->status = $status;
			return $instance;
		}

	}

?>