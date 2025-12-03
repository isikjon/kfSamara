<?php

	class pagInfo {

		public $id, $link, $title, $description, $keywords, $content, $isSimple, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->link = isset($data['link']) ? $data['link'] : null;
					$this->title = isset($data['title']) ? $data['title'] : null;
					$this->description = isset($data['description']) ? $data['description'] : null;
					$this->keywords = isset($data['keywords']) ? $data['keywords'] : null;
					$this->content = isset($data['content']) ? $data['content'] : null;
					$this->isSimple = isset($data['isSimple']) ? (int)$data['isSimple'] : 0;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->link = $data['Link'];
					$this->title = $data['Title'];
					$this->description = $data['Description'];
					$this->keywords = $data['Keywords'];
					$this->content = $data['Content'];
					$this->isSimple = (int)$data['IsSimple'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $link = null, $title = null, $description = null, $keywords = null, $content = null, $isSimple = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->link = $link;
			$instance->title = $title;
			$instance->description = $description;
			$instance->keywords = $keywords;
			$instance->content = $content;
			$instance->isSimple = $isSimple;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>