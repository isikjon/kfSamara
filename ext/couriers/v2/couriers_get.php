<?php

	require_once __ENGINE		. 'accountings.php';
	require_once __ENGINE		. 'orders.php';
	require_once __ENGINE		. 'users.php';

	require_once __ENUMS		. 'accountingdirection.php';
	require_once __ENUMS		. 'accountingtype.php';
	require_once __ENUMS		. 'commonstatus.php';
	require_once __ENUMS		. 'userstatus.php';
	require_once __ENUMS		. 'usertype.php';


	$phone = isset($_POST['phone']) ? $_POST['phone'] : null;
	$phone = helper::phoneNormalize($phone);
	if (is_null($phone)) throw new NotFoundException('Phone empty');

	$couriers = new UsersController($eo->db, 'users');
	$res = $couriers->byPhoneGet($phone);
	if (is_null($res)) throw new NotFoundException('Courier not found');
	if ($res->type !== UserTypeEnum::COURIER) throw new NotFoundException('Courier not found');
	if ($res->status !== UserStatusEnum::ACTIVE) throw new NotFoundException('Courier is in active');

	$output = array();

	$accountings = new AccountingsController($eo->db, 'accountings');
	$res = $accountings->get(array('conditions' => array(array('k' => 'userId', 'v' => $res->id),array('k' => 'status', 'v' => CommonStatusEnum::ACTIVE),array('k' => 'direction', 'v' => AccountingDirectionEnum::CREDIT),array('k' => 'type', 'v' => AccountingTypeEnum::COURIER))));
	if (sizeof($res)) {
		$orders = new OrdersController($eo->db, 'orders');
		for ($i = 0, $j = sizeof($res); $i < $j; $i++) {
			$orderInfo = $orders->byIdGet($res[$i]->orderId);
			$address = $orderInfo ? $orderInfo->address : null;
			array_push($output, array('areaId' => $res[$i]->areaId, 'dayShiftId' => $res[$i]->dayShiftId, 'orderId' => $res[$i]->orderId, 'amount' => $res[$i]->amountFull, 'orderAmount' => $res[$i]->amount, 'dept' => $res[$i]->debt, 'address' => $address, 'courierName' => $res[$i]->userName));
		}
	}
	else throw new ExitException('Долгов нет');

?>