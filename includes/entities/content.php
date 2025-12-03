<?php

	class contentInfo {

		public $id, $link, $name, $content, $sortOrder;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->link = isset($data['link']) ? $data['link'] : null;
					$this->name = isset($data['name']) ? $data['name'] : null;
					$this->content = isset($data['content']) ? $data['content'] : null;
					$this->sortOrder = isset($data['sortOrder']) ? (int)$data['sortOrder'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->link = $data['Link'];
					$this->name = $data['Name'];
					$this->content = $data['Content'];
					$this->sortOrder = (int)$data['SortOrder'];
				}
			}
			return $this;
		}

		public static function create($id, $link = null, $name = null, $content = null, $sortOrder = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->link = $link;
			$instance->name = $name;
			$instance->content = $content;
			$instance->sortOrder = $sortOrder;
			return $instance;
		}

	}

?>