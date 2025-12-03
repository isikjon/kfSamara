<?php

	class refpromoInfo {

		public $id, $path, $dateCreate, $dateModify;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->path = isset($data['path']) ? $data['path'] : null;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
					$this->dateModify = isset($data['dateModify']) ? (int)$data['dateModify'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->path = $data['Path'];
					$this->dateCreate = (int)$data['DateCreate'];
					$this->dateModify = (int)$data['DateModify'];
				}
			}
			return $this;
		}

		public static function create($id, $path = null, $dateCreate = null, $dateModify = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->path = $path;
			$instance->dateCreate = $dateCreate;
			$instance->dateModify = $dateModify;
			return $instance;
		}

	}

?>