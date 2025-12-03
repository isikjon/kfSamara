<?php

	class clientcardInfo {

		public $id, $clientId, $accountId, $cardFirstSix, $cardLastFour, $cardType, $cardExpDate, $issuer, $token, $status, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->clientId = isset($data['clientId']) ? (int)$data['clientId'] : 0;
					$this->accountId = isset($data['accountId']) ? $data['accountId'] : null;
					$this->cardFirstSix = isset($data['cardFirstSix']) ? $data['cardFirstSix'] : null;
					$this->cardLastFour = isset($data['cardLastFour']) ? $data['cardLastFour'] : null;
					$this->cardType = isset($data['cardType']) ? $data['cardType'] : null;
					$this->cardExpDate = isset($data['cardExpDate']) ? $data['cardExpDate'] : null;
					$this->issuer = isset($data['issuer']) ? $data['issuer'] : null;
					$this->token = isset($data['token']) ? $data['token'] : null;
					$this->status = isset($data['status']) ? (int)$data['status'] : 0;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->clientId = (int)$data['ClientId'];
					$this->accountId = $data['AccountId'];
					$this->cardFirstSix = $data['CardFirstSix'];
					$this->cardLastFour = $data['CardLastFour'];
					$this->cardType = $data['CardType'];
					$this->cardExpDate = $data['CardExpDate'];
					$this->issuer = $data['Issuer'];
					$this->token = $data['Token'];
					$this->status = (int)$data['Status'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $clientId = null, $accountId = null, $cardFirstSix = null, $cardLastFour = null, $cardType = null, $cardExpDate = null, $issuer = null, $token = null, $status = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->clientId = $clientId;
			$instance->accountId = $accountId;
			$instance->cardFirstSix = $cardFirstSix;
			$instance->cardLastFour = $cardLastFour;
			$instance->cardType = $cardType;
			$instance->cardExpDate = $cardExpDate;
			$instance->issuer = $issuer;
			$instance->token = $token;
			$instance->status = $status;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>