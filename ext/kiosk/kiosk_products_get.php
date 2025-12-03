<?php

	require_once __ENGINE		. 'categories.php';
	require_once __ENGINE		. 'products.php';
	require_once __ENGINE		. 'sections.php';

	require_once __ENUMS		. 'commonstatus.php';


	Logs::add($_GET, 'ext.kiosk_products_get');
	
	$areaId = isset($_GET['areaId']) ? (int)$_GET['areaId'] : 0;
	if ($areaId === 0) {
		Logs::add('AreaId not set', 'ext.kiosk_products_get');
		throw new NotFoundException('Area not found');
	}

	$categories = new CategoriesController($eo->db, 'categories');
	$categoriesAll = $categories->get(array('conditions' => array(array('k' => 'status', 'v' => CommonStatusEnum::ACTIVE)),'orders' => array(array('k' => 'sortOrder', 'isd' => BaseOrderTypeEnum::ASC))));

	$sections = new SectionsController($eo->db, 'sections');
	$sectionsAll = $sections->get(array('conditions' => array(array('k' => 'status', 'v' => CommonStatusEnum::ACTIVE)),'orders' => array(array('k' => 'sortOrder', 'isd' => BaseOrderTypeEnum::ASC))));

	$productsList = array();
	$products = new ProductsController($eo->db, 'products');
	$productsItems = $products->get(array('conditions' => array(array('k' => 'status', 'v' => CommonStatusEnum::ACTIVE),array('k' => 'siteHide', 'v' => CommonStatusEnum::IN_ACTIVE)),'orders' => array(array('k' => 'sortOrder', 'isd' => BaseOrderTypeEnum::DESC))));
	$productsAll = array();
	for ($i = 0, $j = sizeof($productsItems); $i < $j; $i++) {
		if ($productsItems[$i]->area1Off === 1 && $areaId === 1) continue;
		if ($productsItems[$i]->area2Off === 1 && $areaId === 2) continue;
		$sec = sectionGet($productsItems[$i]->sectionId, $sectionsAll);
		if ($sec) {
			if ($productsItems[$i]->categoryId === 0) {
				array_push($productsAll, productGet($productsItems[$i]));
				continue;
			}
			$cat = categoryGet($productsItems[$i]->categoryId, $categoriesAll);
			if ($cat) 
				array_push($productsAll, productGet($productsItems[$i]));
		}
	}
	$productsSections = array_reduce(
		$productsAll,
		function($carry, $item) {
			$arr = isset($carry[$item->sectionId]) ? $carry[$item->sectionId] : array();
			array_push($arr, $item);
			$carry[$item->sectionId] = $arr;
			return $carry;
		},
		array()
	);
	foreach ($productsSections as $p) {
		$cats = array_reduce(
			$p,
			function($carry, $item) {
				$arr = isset($carry[$item->categoryId]) ? $carry[$item->categoryId] : array();
				array_push($arr, $item);
				$carry[$item->categoryId] = $arr;
				return $carry;
			},
			array()
		);
		usort($cats, function($a, $b) use ($categoriesAll) {
			$cat1 = categoryGet($a[0]->categoryId, $categoriesAll);
			$cat2 = categoryGet($b[0]->categoryId, $categoriesAll);
			if ($cat1 === null || $cat2 === null) return false;
			return $cat1->sortOrder < $cat2->sortOrder;
		});
		$productsList[$p[0]->sectionId] = $cats;
	}

	$output = $productsList;


	// private functions
	function categoryGet($id, $categories) {
		foreach ($categories as $cat) {
			if ($cat->id === $id) return $cat;
		}
		return null;
	}
	function sectionGet($id, $sections) {
		foreach ($sections as $sec) {
			if ($sec->id === $id) return $sec;
		}
		return null;
	}
	function productGet($product) {
		$assetsUrl = 'https://kfsamara.ru/assets/products/';
		$productInfo = new stdClass();
		$productInfo->id = $product->id;
		$productInfo->sectionId = $product->sectionId;
		$productInfo->sectionName = $product->sectionName;
		$productInfo->categoryId = $product->categoryId;
		$productInfo->categoryName = $product->categoryName;
		$productInfo->name = $product->name;
		$productInfo->description = $product->description;
		$productInfo->price = $product->price;
		$productInfo->priceDiscount = $product->priceDiscount;
		$productInfo->discount = $product->discount;
		$productInfo->discountPercent = $product->discountPercent;
		$productInfo->measure = $product->measure;
		$productInfo->measureType = $product->measureType;
		$productInfo->image = $product->image ? sprintf('%s%s',$assetsUrl, $product->image) : null;
		$productInfo->image2 = $product->image2 ? sprintf('%s%s',$assetsUrl, $product->image2) : null;
		$productInfo->image3 = $product->image3 ? sprintf('%s%s',$assetsUrl, $product->image3) : null;	
		$productInfo->image4 = $product->image4 ? sprintf('%s%s',$assetsUrl, $product->image4) : null;
		$productInfo->image5 = $product->image5 ? sprintf('%s%s',$assetsUrl, $product->image5) : null;
		$productInfo->imageMain = $product->imageMain;
		$productInfo->isNew = $product->isNew;
		return $productInfo;
	}

?>