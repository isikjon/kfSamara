<?php

	require_once __ENGINE		. 'clientranks.php';
	require_once __ENGINE		. 'clientranktypes.php';
	require_once __ENGINE		. 'clients.php';
	require_once __ENGINE		. 'deliveryareas.php';
	require_once __ENGINE		. 'products.php';
	require_once __ENGINE		. 'orders.php';
	require_once __ENGINE		. 'settings.php';

	require_once __ENUMS		. 'clientstatus.php';
	require_once __ENUMS		. 'commonstatus.php';
	require_once __ENUMS		. 'orderpaymenttype.php';
	require_once __ENUMS		. 'orderpickup.php';
	require_once __ENUMS		. 'ordertargettype.php';
	require_once __ENUMS		. 'ordertype.php';

	if (!isset($postData)) {
		Logs::add('Post data not set', 'ext.saybot.saybot_api_create_order');
		throw new Exception('Post data not set');
	}

	Logs::add($postData, 'ext.saybot.saybot_api_create_order');

	$phone = isset($postData['phone']) ? $postData['phone'] : null;
	if (empty($phone)) {
		Logs::add('Phone not set', 'ext.saybot.saybot_api_create_order');
		throw new Exception('Phone is empty');
	}
	$items = isset($postData['items']) ? $postData['items'] : null;
	if (empty($items)) {
		Logs::add('Items not set', 'ext.saybot.saybot_api_create_order');
		throw new Exception('Items is empty');
	}
	if (!isset($postData['deliveryAddress'])) {
		Logs::add('Address not set', 'ext.saybot.saybot_api_create_order');
		throw new Exception('Address is empty');
	}
	if (!isset($postData['deliveryAddress']['street'])) {
		Logs::add('Street address not set', 'ext.saybot.saybot_api_create_order');
		throw new Exception('Street address is empty');
	}
	if (!isset($postData['deliveryAddress']['building'])) {
		Logs::add('Building address not set', 'ext.saybot.saybot_api_create_order');
		throw new Exception('Building address is empty');
	}

	$address = sprintf('%s, %s', $postData['deliveryAddress']['street'], $postData['deliveryAddress']['building']);
	$json = json_decode(geoGet($address));

	$latitude = 0;
	$longitude = 0;

	if (isset($json) && isset($json->response) && isset($json->response->GeoObjectCollection) && isset($json->response->GeoObjectCollection->featureMember) && sizeof($json->response->GeoObjectCollection->featureMember)) {
		$geo = $json->response->GeoObjectCollection->featureMember[0]->GeoObject;
		$coors = explode(' ', $geo->Point->pos);
		$latitude = (double)$coors[1];
		$longitude = (double)$coors[0];
		$address = $geo->name;
	}
	if ($latitude === 0 || $longitude === 0) {
		Logs::add(sprintf('Coordinates not find for address %s', $address), 'ext.saybot.saybot_api_create_order');
		throw new Exception('Coordinates not find');
	}

	if (isset($postData['deliveryAddress']['flat'])) $address = sprintf('%s, кв. %s', $address, $postData['deliveryAddress']['flat']);
	if (isset($postData['deliveryAddress']['entrance'])) $address = sprintf('%s, подъезд %s', $address, $postData['deliveryAddress']['entrance']);
	if (isset($postData['deliveryAddress']['floor'])) $address = sprintf('%s, этаж %s', $address, $postData['deliveryAddress']['floor']);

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

	$deliveryareas = new DeliveryareasController($eo->db, 'deliveryareas');
	$delivery = $deliveryareas->byAreaDefaultGet(array('latitude' => $latitude, 'longitude' => $longitude));
	$deliveryCost = $delivery->price;

	$clientId = 0;
	$clientName = '';
	$clients = new ClientsController($eo->db, 'clients');
	$res = $clients->byPhoneGetLite($phone);
	if ($res) {
		$clientId = $res->id;
		$clientName = $res->name;
	} else {
		$clientInfo = new clientInfo();
		$clientInfo->phone = $phone;
		$clientInfo->status = ClientStatusEnum::ACTIVE;
		$res = $clients->add(array('data' => (array)$clientInfo));
		$clientId = $res['id'];
	}

	$priceFull = $price;

	$settings = new SettingsController($eo->db, 'settings');
	$setInfo = $settings->byCodeAreaGet(array('code' => 'delivery-delay', 'areaId' => $delivery->id));
	$delayMode = $setInfo->value;

	$isPickup = isset($postData['isSelfPickup']) && $postData['isSelfPickup'] === true ? OrderPickupEnum::PICKUP : OrderPickupEnum::DELIVERY;
	$pack = isset($postData['isCompactPackaging']) && $postData['isCompactPackaging'] === true ? 'Компактно' : 'Порционно';

	$data = array(
		'isRobotOrder'		=> true,
		'phone'				=> $phone,
		'clientId'			=> $clientId,
		'cutlery'			=> isset($postData['cutleryQuantity']) ? ((int)$postData['cutleryQuantity'] || 0) : 0,
		'commnet'			=> sprintf('%s %s', isset($postData['comment']) ? $postData['comment'] : '', $pack),
		'isPickup'			=> $isPickup,
		'address'			=> $address,
		'latitude'			=> $latitude,
		'longitude'			=> $longitude,
		'type'				=> OrderTypeEnum::CLIENT,
		'paymentType'		=> OrderPaymentTypeEnum::CASH,
		'target'			=> OrderTargetTypeEnum::ROBOT,
		'platform'			=> 'saybot robot',
		'version'			=> __VERSION,
		'products'			=> $productList,
		'price'				=> $priceFull,
		'priceFull'			=> $priceFull,
		'delayMode'			=> $delayMode,
		'status'			=> OrderStatusEnum::ROBOT_PREPARE
	);
	if (!empty($clientName)) $data['name'] = $clientName;

	$orders = new OrdersController($eo->db, 'orders');
	$res = $orders->priceGet(array('data' => $data, 'cart' => $cart));

	$data['priceFull'] = $res['priceFull'];

	$res = $orders->create(array('data' => $data, 'cart' => $cart));

	$id = (int)$res['id'];
	if ($id === 0) {
		Logs::add('Order not created', 'ext.saybot.saybot_api_create_order.success');
		throw new Exception('Order not created');
	}
	$orderInfo = $orders->byIdGet($id);
	if ($orderInfo === null) {
		Logs::add('Order not found', 'ext.saybot.saybot_api_create_order.success');
		throw new NotFoundException('Order not found');
	}

	$output = array(
		'orderId'				=> $id,
		'totalAmount'			=> $orderInfo->priceFull,
		'deliveryAmount'		=> $isPickup === OrderPickupEnum::PICKUP ? 0 : ($orderInfo->deliveryIsFree ? 0 : $deliveryCost),
		'estimatedDeliveryTime' => $isPickup === OrderPickupEnum::PICKUP ? ($delayMode === 1 ? 35 : 30) : ($delayMode === 1 ? 120 : 90)
	);

	Logs::add($output, 'ext.saybot.saybot_api_create_order.success');


	// private functions
	function geoGet($address) {
		$url = sprintf('https://geocode-maps.yandex.ru/1.x/?apikey=%s&format=json&lang=ru_RU&geocode=%s&bbox=49.931105,53.055032~50.542037,53.523707&rspn=1', __MAP_KEY_YANDEX, urlencode($address));
		$curl = curl_init();
		curl_setopt_array($curl, array(
			CURLOPT_URL => $url,
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => '',
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 0,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => 'GET'
		));
		$response = curl_exec($curl);
		curl_close($curl);
		return $response;
	}

?>