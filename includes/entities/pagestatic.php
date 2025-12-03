<?php

	class pagestaticInfo {

		public $id, $title, $description, $content, $dateStart, $dateEnd, $isBlock, $status;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->title = isset($data['title']) ? $data['title'] : null;
					$this->description = isset($data['description']) ? $data['description'] : null;
					$this->content = isset($data['content']) ? $data['content'] : null;
					$this->dateStart = isset($data['dateStart']) ? (int)$data['dateStart'] : 0;
					$this->dateEnd = isset($data['dateEnd']) ? (int)$data['dateEnd'] : 0;
					$this->isBlock = isset($data['isBlock']) ? (int)$data['isBlock'] : 0;
					$this->status = isset($data['status']) ? (int)$data['status'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->title = $data['Title'];
					$this->description = $data['Description'];
					$this->content = $data['Content'];
					$this->dateStart = (int)$data['DateStart'];
					$this->dateEnd = (int)$data['DateEnd'];
					$this->isBlock = (int)$data['IsBlock'];
					$this->status = (int)$data['Status'];
				}
			}
			return $this;
		}

		public static function create($id, $title = null, $description = null, $content = null, $dateStart = null, $dateEnd = null, $isBlock = null, $status = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->title = $title;
			$instance->description = $description;
			$instance->content = $content;
			$instance->dateStart = $dateStart;
			$instance->dateEnd = $dateEnd;
			$instance->isBlock = $isBlock;
			$instance->status = $status;
			return $instance;
		}

	}

?>