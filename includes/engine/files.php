<?php

	require_once __DAL		. 'files.php';

	class FilesController {

		private $obj;

		public function __construct($db, $controllerName) {
			$this->obj = new Files();
		}

		public function add($data) {
			$res = $this->obj->add(new fileInfo($data, true));
			Logs::add(null);
			return $res;
		}

		public function delete($data) {
			$this->obj->delete(new fileInfo($data['data'], true));
			Logs::add(null);
		}

	}

?>