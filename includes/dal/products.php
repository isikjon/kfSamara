<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'product.php';

	class ProductsBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM products' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'productInfo');
		}

		public function add(productInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO products ( SectionId, SectionName, CategoryId, CategoryName, Name, Description, Price, PriceDiscount, Discount, DiscountPercent, Measure, MeasureType, Additive, Image, Image2, Image3, Image4, Image5, ImageMain, IsNew, Area1Off, Area2Off, Status, SiteHide, SortOrder, DateCreate ) VALUES ( ' . parent::value(isset($data->sectionId) ? $data->sectionId : NULL) . ', ' . parent::quote(isset($data->sectionName) ? $data->sectionName : NULL) . ', ' . parent::value(isset($data->categoryId) ? $data->categoryId : NULL) . ', ' . parent::quote(isset($data->categoryName) ? $data->categoryName : NULL) . ', ' . parent::quote(isset($data->name) ? $data->name : NULL) . ', ' . parent::quote(isset($data->description) ? $data->description : NULL) . ', ' . parent::value(isset($data->price) ? $data->price : NULL) . ', ' . parent::value(isset($data->priceDiscount) ? $data->priceDiscount : NULL) . ', ' . parent::value(isset($data->discount) ? $data->discount : NULL) . ', ' . parent::value(isset($data->discountPercent) ? $data->discountPercent : NULL) . ', ' . parent::quote(isset($data->measure) ? $data->measure : NULL) . ', ' . parent::quote(isset($data->measureType) ? $data->measureType : NULL) . ', ' . parent::value(isset($data->additive) ? $data->additive : NULL) . ', ' . parent::quote(isset($data->image) ? $data->image : NULL) . ', ' . parent::quote(isset($data->image2) ? $data->image2 : NULL) . ', ' . parent::quote(isset($data->image3) ? $data->image3 : NULL) . ', ' . parent::quote(isset($data->image4) ? $data->image4 : NULL) . ', ' . parent::quote(isset($data->image5) ? $data->image5 : NULL) . ', ' . parent::value(isset($data->imageMain) ? $data->imageMain : NULL) . ', ' . parent::value(isset($data->isNew) ? $data->isNew : NULL) . ', ' . parent::value(isset($data->area1Off) ? $data->area1Off : NULL) . ', ' . parent::value(isset($data->area2Off) ? $data->area2Off : NULL) . ', ' . parent::value(isset($data->status) ? $data->status : NULL) . ', ' . parent::value(isset($data->siteHide) ? $data->siteHide : NULL) . ', ' . parent::value(isset($data->sortOrder) ? $data->sortOrder : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(productInfo $data, $conditions) {
			$this->conn->prepare('UPDATE products SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM products' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/products.php';

?>