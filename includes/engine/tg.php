<?php

	require_once __DAL		. 'tg.php';

	class TgController {

		private $obj;

		public function __construct() {
			$this->obj = new Tg(null);
		}

		public function send($order, $ispaid) {
			$res = $this->obj->send($order, $ispaid);
			Logs::add(array($res, $order));
			return $res;
		}

		public function customSend($message) {
			$res = $this->obj->customSend($message);
			Logs::add(array($res, $message));
			return $res;

		}

	}

?>