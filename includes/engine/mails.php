<?php

	require_once __DAL		. 'mails.php';

	class MailsController {

		private $obj;

		public function __construct() {
			$this->obj = new Mails(null);
		}

		public function add($data) {
			$res = $this->obj->add(new mailInfo($data, true));
			Logs::add(null);
			return $res;
		}

	}

?>