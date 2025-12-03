<?php

	class adInfo {

		public $id, $link, $name, $content;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->link = isset($data['link']) ? $data['link'] : null;
					$this->name = isset($data['name']) ? $data['name'] : null;
					$this->content = isset($data['content']) ? $data['content'] : null;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->link = $data['Link'];
					$this->name = $data['Name'];
					$this->content = $data['Content'];
				}
			}
			return $this;
		}

		public static function create($id, $link = null, $name = null, $content = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->link = $link;
			$instance->name = $name;
			$instance->content = $content;
			return $instance;
		}

	}

?>