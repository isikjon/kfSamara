<?php

	class clientbalancetierInfo {

		public $id, $name, $amount;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->name = isset($data['name']) ? $data['name'] : null;
					$this->amount = isset($data['amount']) ? (int)$data['amount'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->name = $data['Name'];
					$this->amount = (int)$data['Amount'];
				}
			}
			return $this;
		}

		public static function create($id, $name = null, $amount = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->name = $name;
			$instance->amount = $amount;
			return $instance;
		}

	}

?>