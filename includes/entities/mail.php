<?php

	class mailInfo {

		public $subject, $body, $to;

		function __construct($data = null) {
			if (!is_null($data)) {
				$this->subject = isset($data['subject']) ? $data['subject'] : null;
				$this->body = isset($data['body']) ? $data['body'] : null;
				$this->to = isset($data['to']) ? $data['to'] : null;
			}
			return $this;
		}

		public static function create($subject, $body, $to) {
			$instance = new self(null);
			$instance->subject = $subject;
			$instance->body = $body;
			$instance->to = $to;
			return $instance;
		}

	}

?>