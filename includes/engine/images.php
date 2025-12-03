<?php

	require_once __DAL		. 'images.php';

	class ImagesController {

		private $obj;

		public function __construct($db, $controllerName) {
			$this->obj = new Images();
		}

		public function add($data) {
			$res = $this->obj->add(new imageInfo($data, true));
			Logs::add(null);
			return $res;
		}

		public function delete($data) {
			$this->obj->delete(new imageInfo($data['data'], true));
			Logs::add(null);
		}

	}

?>