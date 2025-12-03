<?php

	require_once __DAL		. 'pushes.php';

	class PushesController {

		private $obj;

		public function __construct() {
			$this->obj = new Pushes(null);
		}

		public function add($data) {
			$res = $this->obj->add(new pushInfo($data, true));
			Logs::add(array($res, $data));
			return $res;
		}

		public function cook($clientId) {
			$res = $this->obj->cook($clientId);
			Logs::add($res);
			return $res;
		}

		public function delay($clientId, $discount, $dateTill) {
			$res = $this->obj->delay($clientId, $discount, $dateTill);
			Logs::add($res);
			return $res;
		}

	}

?>