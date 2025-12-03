<?php

	class saybotInfo {

		public $id, $phone, $name, $products, $amount, $address, $time, $ispaid, $ispickup, $date, $asr;

		function __construct($data = null) {
			if (!is_null($data)) {
				$this->id = isset($data['id']) ? (int)$data['id'] : null;
				$this->phone = isset($data['phone']) ? (int)$data['phone'] : null;
				$this->name = isset($data['name']) ? $data['name'] : null;
				$this->products = isset($data['products']) ? $data['products'] : null;
				$this->amount = isset($data['amount']) ? $data['amount'] : null;
				$this->address = isset($data['address']) ? $data['address'] : null;
				$this->time = isset($data['time']) ? $data['time'] : null;
				$this->ispaid = isset($data['ispaid']) ? $data['ispaid'] : null;
				$this->ispickup = isset($data['ispickup']) ? $data['ispickup'] : null;
				$this->date = isset($data['date']) ? $data['date'] : null;
				$this->asr = isset($data['asr']) ? $data['asr'] : null;
			}
			return $this;
		}

		public static function create($id, $phone, $name, $products, $amount, $address, $time, $ispaid, $ispickup, $date, $asr) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->phone = $phone;
			$instance->name = $name;
			$instance->products = $products;
			$instance->amount = $amount;
			$instance->address = $address;
			$instance->time = $time;
			$instance->ispaid = $ispaid;
			$instance->ispickup = $ispickup;
			$instance->date = $date;
			$instance->asr = $asr;
			return $instance;
		}

	}

?>