<?php

	class clientscriptitemInfo {

		public $id, $clientScriptId, $clientScriptProductId, $itemName;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->clientScriptId = isset($data['clientScriptId']) ? (int)$data['clientScriptId'] : 0;
					$this->clientScriptProductId = isset($data['clientScriptProductId']) ? (int)$data['clientScriptProductId'] : 0;
					$this->itemName = isset($data['itemName']) ? $data['itemName'] : null;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->clientScriptId = (int)$data['ClientScriptId'];
					$this->clientScriptProductId = (int)$data['ClientScriptProductId'];
					$this->itemName = $data['ItemName'];
				}
			}
			return $this;
		}

		public static function create($id, $clientScriptId = null, $clientScriptProductId = null, $itemName = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->clientScriptId = $clientScriptId;
			$instance->clientScriptProductId = $clientScriptProductId;
			$instance->itemName = $itemName;
			return $instance;
		}

	}

?>