<?php

	class clientscriptproductInfo {

		public $id, $name, $image, $imageCover, $isSingle;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->name = isset($data['name']) ? $data['name'] : null;
					$this->image = isset($data['image']) ? $data['image'] : null;
					$this->imageCover = isset($data['imageCover']) ? $data['imageCover'] : null;
					$this->isSingle = isset($data['isSingle']) ? (int)$data['isSingle'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->name = $data['Name'];
					$this->image = $data['Image'];
					$this->imageCover = $data['ImageCover'];
					$this->isSingle = (int)$data['IsSingle'];
				}
			}
			return $this;
		}

		public static function create($id, $name = null, $image = null, $imageCover = null, $isSingle = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->name = $name;
			$instance->image = $image;
			$instance->imageCover = $imageCover;
			$instance->isSingle = $isSingle;
			return $instance;
		}

	}

?>