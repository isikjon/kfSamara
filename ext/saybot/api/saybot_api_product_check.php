<?php

	require_once __ENGINE		. 'products.php';

	require_once __ENUMS		. 'commonstatus.php';


	$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
	if ($id === 0) {
		Logs::add('Product ID not set', 'ext.saybot.saybot_api_product_check');
		throw new NotFoundException('Product not found');
	}

	Logs::add($_GET, 'ext.saybot.saybot_api_product_check');

	$products = new ProductsController($eo->db, 'products');
	$productInfo = $products->byIdGet($id);
	if (is_null($productInfo)) {
		Logs::add(sprintf('Product not found. ID: %s', $id), 'ext.saybot.saybot_api_product_check');
		throw new NotFoundException('Product not found');
	}

	$output = array('isAvailable' => $productInfo->status === CommonStatusEnum::ACTIVE);

?>