<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'mail.php';

	class Mails extends Base {

		public function add(mailInfo $data) {
			$from = __MAIL_FROM;
			$this->send($from, $data->to, $data->subject, $data->body);
			return null;
		}

		// private
		private function send($from, $to, $subject, $body) {
			$rn = "\r\n";
			$header = 'Content-Transfer-Encoding: 8bit' . $rn;
			$header .= 'Content-type: text/plain; charset=UTF-8' . $rn;
			//$header .= 'X-Mailer: PAVIT Mail Machine' . $rn;
			//$header .= 'MIME-Version: 1.0' . $rn;
			$header .= sprintf('From: %s', $from) . $rn;
			$header .= sprintf('Subject: %s', $subject) . $rn;

			@mail($to, $subject, $body, $header);
		}

	}

?>