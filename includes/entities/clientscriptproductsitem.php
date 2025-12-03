<?php

	class clientscriptproductsitemInfo {

		public $id, $clientScriptProductsId, $productId, $productName;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->clientScriptProductsId = isset($data['clientScriptProductsId']) ? (int)$data['clientScriptProductsId'] : 0;
					$this->productId = isset($data['productId']) ? (int)$data['productId'] : 0;
					$this->productName = isset($data['productName']) ? $data['productName'] : null;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->clientScriptProductsId = (int)$data['ClientScriptProductsId'];
					$this->productId = (int)$data['ProductId'];
					$this->productName = $data['ProductName'];
				}
			}
			return $this;
		}

		public static function create($id, $clientScriptProductsId = null, $productId = null, $productName = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->clientScriptProductsId = $clientScriptProductsId;
			$instance->productId = $productId;
			$instance->productName = $productName;
			return $instance;
		}

	}

?>