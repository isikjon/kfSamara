<?php

	class orderCompetitionInfo {

		public $clientId, $clientName, $phone, $count, $price;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->clientId = isset($data['clientId']) ? (int)$data['clientId'] : 0;
					$this->clientName = isset($data['clientName']) ? $data['clientName'] : null;
					$this->phone = isset($data['phone']) ? $data['phone'] : null;
					$this->count = isset($data['count']) ? (int)$data['count'] : 0;
					$this->price = isset($data['price']) ? (int)$data['price'] : 0;
				}
				else {
					$this->clientId = (int)$data['ClientId'];
					$this->clientName = $data['ClientName'];
					$this->phone = $data['Phone'];
					$this->count = isset($data['Count']) ? (int)$data['Count'] : 0;
					$this->price = isset($data['Price']) ? (int)$data['Price'] : 0;
				}
			}
			return $this;
		}

	}

?>