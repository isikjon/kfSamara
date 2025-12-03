<?php

	class productrelationitemInfo {

		public $id, $productRelationId, $productId, $productName;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->productRelationId = isset($data['productRelationId']) ? (int)$data['productRelationId'] : 0;
					$this->productId = isset($data['productId']) ? (int)$data['productId'] : 0;
					$this->productName = isset($data['productName']) ? $data['productName'] : null;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->productRelationId = (int)$data['ProductRelationId'];
					$this->productId = (int)$data['ProductId'];
					$this->productName = $data['ProductName'];
				}
			}
			return $this;
		}

		public static function create($id, $productRelationId = null, $productId = null, $productName = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->productRelationId = $productRelationId;
			$instance->productId = $productId;
			$instance->productName = $productName;
			return $instance;
		}

	}

?>