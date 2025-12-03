<?php

	class SmsController extends SmsBaseController {

		public function text($phone, $text) {
			$res = $this->controller->text($phone, $text);
			Logs::add(null);
			return $res;
		}

	}

?>