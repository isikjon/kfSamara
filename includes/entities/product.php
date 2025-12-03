<?php

	class productInfo {

		public $id, $sectionId, $sectionName, $categoryId, $categoryName, $name, $description, $price, $priceDiscount, $discount, $discountPercent, $measure, $measureType, $additive, $image, $image2, $image3, $image4, $image5, $imageMain, $isNew, $area1Off, $area2Off, $status, $siteHide, $sortOrder, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->sectionId = isset($data['sectionId']) ? (int)$data['sectionId'] : 0;
					$this->sectionName = isset($data['sectionName']) ? $data['sectionName'] : null;
					$this->categoryId = isset($data['categoryId']) ? (int)$data['categoryId'] : 0;
					$this->categoryName = isset($data['categoryName']) ? $data['categoryName'] : null;
					$this->name = isset($data['name']) ? $data['name'] : null;
					$this->description = isset($data['description']) ? $data['description'] : null;
					$this->price = isset($data['price']) ? (int)$data['price'] : 0;
					$this->priceDiscount = isset($data['priceDiscount']) ? (int)$data['priceDiscount'] : 0;
					$this->discount = isset($data['discount']) ? (int)$data['discount'] : 0;
					$this->discountPercent = isset($data['discountPercent']) ? (int)$data['discountPercent'] : 0;
					$this->measure = isset($data['measure']) ? $data['measure'] : null;
					$this->measureType = isset($data['measureType']) ? $data['measureType'] : null;
					$this->additive = isset($data['additive']) ? (int)$data['additive'] : 0;
					$this->image = isset($data['image']) ? $data['image'] : null;
					$this->image2 = isset($data['image2']) ? $data['image2'] : null;
					$this->image3 = isset($data['image3']) ? $data['image3'] : null;
					$this->image4 = isset($data['image4']) ? $data['image4'] : null;
					$this->image5 = isset($data['image5']) ? $data['image5'] : null;
					$this->imageMain = isset($data['imageMain']) ? (int)$data['imageMain'] : 0;
					$this->isNew = isset($data['isNew']) ? (int)$data['isNew'] : 0;
					$this->area1Off = isset($data['area1Off']) ? (int)$data['area1Off'] : 0;
					$this->area2Off = isset($data['area2Off']) ? (int)$data['area2Off'] : 0;
					$this->status = isset($data['status']) ? (int)$data['status'] : 0;
					$this->siteHide = isset($data['siteHide']) ? (int)$data['siteHide'] : 0;
					$this->sortOrder = isset($data['sortOrder']) ? (int)$data['sortOrder'] : 0;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->sectionId = (int)$data['SectionId'];
					$this->sectionName = $data['SectionName'];
					$this->categoryId = (int)$data['CategoryId'];
					$this->categoryName = $data['CategoryName'];
					$this->name = $data['Name'];
					$this->description = $data['Description'];
					$this->price = (int)$data['Price'];
					$this->priceDiscount = (int)$data['PriceDiscount'];
					$this->discount = (int)$data['Discount'];
					$this->discountPercent = (int)$data['DiscountPercent'];
					$this->measure = $data['Measure'];
					$this->measureType = $data['MeasureType'];
					$this->additive = (int)$data['Additive'];
					$this->image = $data['Image'];
					$this->image2 = $data['Image2'];
					$this->image3 = $data['Image3'];
					$this->image4 = $data['Image4'];
					$this->image5 = $data['Image5'];
					$this->imageMain = (int)$data['ImageMain'];
					$this->isNew = (int)$data['IsNew'];
					$this->area1Off = (int)$data['Area1Off'];
					$this->area2Off = (int)$data['Area2Off'];
					$this->status = (int)$data['Status'];
					$this->siteHide = (int)$data['SiteHide'];
					$this->sortOrder = (int)$data['SortOrder'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $sectionId = null, $sectionName = null, $categoryId = null, $categoryName = null, $name = null, $description = null, $price = null, $priceDiscount = null, $discount = null, $discountPercent = null, $measure = null, $measureType = null, $additive = null, $image = null, $image2 = null, $image3 = null, $image4 = null, $image5 = null, $imageMain = null, $isNew = null, $area1Off = null, $area2Off = null, $status = null, $siteHide = null, $sortOrder = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->sectionId = $sectionId;
			$instance->sectionName = $sectionName;
			$instance->categoryId = $categoryId;
			$instance->categoryName = $categoryName;
			$instance->name = $name;
			$instance->description = $description;
			$instance->price = $price;
			$instance->priceDiscount = $priceDiscount;
			$instance->discount = $discount;
			$instance->discountPercent = $discountPercent;
			$instance->measure = $measure;
			$instance->measureType = $measureType;
			$instance->additive = $additive;
			$instance->image = $image;
			$instance->image2 = $image2;
			$instance->image3 = $image3;
			$instance->image4 = $image4;
			$instance->image5 = $image5;
			$instance->imageMain = $imageMain;
			$instance->isNew = $isNew;
			$instance->area1Off = $area1Off;
			$instance->area2Off = $area2Off;
			$instance->status = $status;
			$instance->siteHide = $siteHide;
			$instance->sortOrder = $sortOrder;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>