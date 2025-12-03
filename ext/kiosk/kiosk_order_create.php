<?php

	require_once __ENGINE		. 'areas.php';
	require_once __ENGINE		. 'clients.php';
	require_once __ENGINE		. 'products.php';
	require_once __ENGINE		. 'orders.php';

	require_once __ENUMS		. 'clientstatus.php';
	require_once __ENUMS		. 'commonstatus.php';
	require_once __ENUMS		. 'orderpaymenttype.php';
	require_once __ENUMS		. 'orderpickup.php';
	require_once __ENUMS		. 'ordertargettype.php';
	require_once __ENUMS		. 'ordertype.php';

	if (!isset($postData)) {
		Logs::add('Post data not set', 'ext.kiosk_order_create');
		throw new Exception('Post data not set');
	}

	Logs::add($postData, 'ext.kiosk_order_create');

	$areaId = isset($postData['areaId']) ? (int)$postData['areaId'] : 0;
	if ($areaId === 0) {
		Logs::add('AreaId not set', 'ext.kiosk_products_get');
		throw new NotFoundException('Area not found');
	}
	$items = isset($postData['items']) ? $postData['items'] : null;
	if (empty($items)) {
		Logs::add('Items not set', 'ext.kiosk_order_create');
		throw new Exception('Items is empty');
	}
	$phone = isset($postData['phone']) ? $postData['phone'] : null;

	$areas = new AreasController($eo->db, 'areas');
	$areaInfo = $areas->byIdGet($areaId);
	if (is_null($areaInfo)) {
		Logs::add('Area not found', 'ext.kiosk_order_create');
		throw new NotFoundException('Area not found');
	}

	$price = 0;
	$productList = '';
	$cart = array();
	$products = new ProductsController($eo->db, 'products');
	for ($i = 0, $j = sizeof($items); $i < $j; $i++) {
		$productInfo = $products->byIdGet($items[$i]['id']);
		if ($productInfo) {
			$quantity = $items[$i]['quantity'];
			$price = $price + ($productInfo->priceDiscount ? $productInfo->priceDiscount : $productInfo->price) * $quantity;
			$productList .= sprintf("%s. %s: %s (%s шт.)\r\n", $i+1, $productInfo->name, $productInfo->price, $quantity);
			$productInfo->quantity = $quantity;
			array_push($cart, json_decode(json_encode($productInfo), true));
		}
	}

	$clientId = null;
	$clientName = null;
	if ($phone) {
		$clients = new ClientsController($eo->db, 'clients');
		$clientInfo = $clients->byPhoneGetLite($phone);
		if ($clientInfo) {
			if ($clientInfo->status !== ClientStatusEnum::ACTIVE)
				Logs::add(sprintf('Client is not active. id: %s, status: %s', $clientInfo->id, $clientInfo->status), 'ext.kiosk_order_create');
			else {
				$clientId = $clientInfo->id;
				$clientName = $clientInfo->name;
			}
		}
	}

	$pack = isset($postData['isCompact']) && $postData['isCompact'] === true ? 'Компактно' : 'Порционно';
	$priceFull = $price;

	$data = array(
		'isKioskOrder'		=> true,
		'areaId'			=> $areaId,
		'cutlery'			=> isset($postData['cutleryQuantity']) ? $postData['cutleryQuantity'] : '1',
		'commnet'			=> sprintf('%s', $pack),
		'isPickup'			=> OrderPickupEnum::PICKUP,
		'address'			=> $areaInfo->address,
		'latitude'			=> $areaInfo->latitude,
		'longitude'			=> $areaInfo->longitude,
		'type'				=> OrderTypeEnum::CLIENT,
		'paymentType'		=> OrderPaymentTypeEnum::CASH,
		'target'			=> OrderTargetTypeEnum::KIOSK,
		'platform'			=> 'kiosk',
		'version'			=> __VERSION,
		'products'			=> $productList,
		'price'				=> $priceFull,
		'priceFull'			=> $priceFull,
		'status'			=> OrderStatusEnum::KIOSK_PREPARE
	);
	if ($phone) $data['phone'] = $phone;
	if ($clientId) $data['clientId'] = $clientId;
	if (!empty($clientName)) $data['name'] = $clientName;

	$orders = new OrdersController($eo->db, 'orders');
	$res = $orders->priceGet(array('data' => $data, 'cart' => $cart));

	$data['priceFull'] = $res['priceFull'];

	$res = $orders->create(array('data' => $data, 'cart' => $cart));

	$id = (int)$res['id'];
	if ($id === 0) {
		Logs::add('Order not created', 'ext.kiosk_order_create');
		throw new Exception('Order not created');
	}
	$orderInfo = $orders->byIdGet($id);
	if ($orderInfo === null) {
		Logs::add('Order not found', 'ext.kiosk_order_create');
		throw new NotFoundException('Order not found');
	}

	$output = array(
		'orderId'		=> $id,
		'amount'		=> $priceFull,
		'amountFinal'	=> $orderInfo->priceFull
	);

	Logs::add($output, 'ext.kiosk_order_create.success');

?>