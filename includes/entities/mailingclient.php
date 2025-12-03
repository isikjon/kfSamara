<?php

	class mailingclientInfo {

		public $id, $mailingId, $clientId, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->mailingId = isset($data['mailingId']) ? (int)$data['mailingId'] : 0;
					$this->clientId = isset($data['clientId']) ? (int)$data['clientId'] : 0;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->mailingId = (int)$data['MailingId'];
					$this->clientId = (int)$data['ClientId'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $mailingId = null, $clientId = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->mailingId = $mailingId;
			$instance->clientId = $clientId;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>