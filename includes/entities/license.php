<?php

	class licenseInfo {

		public $domain, $apiKey, $dateExpire, $status;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->domain = isset($data['domain']) ? $data['domain'] : null;
					$this->apiKey = isset($data['apiKey']) ? $data['apiKey'] : null;
					$this->dateExpire = isset($data['dateExpire']) ? (int)$data['dateExpire'] : 0;
					$this->status = isset($data['status']) ? (int)$data['status'] : 0;
				}
				else {
					$this->domain = $data['Domain'];
					$this->apiKey = $data['ApiKey'];
					$this->dateExpire = (int)$data['DateExpire'];
					$this->status = (int)$data['Status'];
				}
			}
			return $this;
		}

		public static function create($domain, $apiKey = null, $dateExpire = null, $status = null) {
			$instance = new self(null);
			$instance->domain = $domain;
			$instance->apiKey = $apiKey;
			$instance->dateExpire = $dateExpire;
			$instance->status = $status;
			return $instance;
		}

	}

?>