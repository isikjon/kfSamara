<?php

	class smsInfo {

		public $id, $phone, $text, $code, $session, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->phone = isset($data['phone']) ? $data['phone'] : null;
					$this->text = isset($data['text']) ? $data['text'] : null;
					$this->code = isset($data['code']) ? $data['code'] : null;
					$this->session = isset($data['session']) ? $data['session'] : null;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->phone = $data['Phone'];
					$this->text = $data['Text'];
					$this->code = $data['Code'];
					$this->session = $data['Session'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $phone = null, $text = null, $code = null, $session = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->phone = $phone;
			$instance->text = $text;
			$instance->code = $code;
			$instance->session = $session;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>