<?php

	require_once __ENGINE		. 'accountingdetails.php';
	require_once __ENGINE		. 'accountings.php';
	require_once __ENGINE		. 'dayshifts.php';
	require_once __ENGINE		. 'users.php';

	require_once __ENUMS		. 'accountingdirection.php';
	require_once __ENUMS		. 'commonstatus.php';
	require_once __ENUMS		. 'userstatus.php';
	require_once __ENUMS		. 'usertype.php';


	Logs::add($_POST, 'ext.couriers_payment.start');

	$phone = isset($_POST['phone']) ? $_POST['phone'] : null;
	$orderId = isset($_POST['orderId']) ? (int)$_POST['orderId'] : null;
	$sum = isset($_POST['sum']) ? (int)$_POST['sum'] : null;
	if (is_null($phone)) throw new NotFoundException('Phone empty');
	if (is_null($sum)) throw new NotFoundException('Amount empty');
	if (is_null($orderId)) throw new NotFoundException('Order empty');

	$couriers = new UsersController($eo->db, 'users');
	$res = $couriers->byPhoneGet($phone);
	if (is_null($res)) throw new NotFoundException('Courier not found');
	if ($res->type !== UserTypeEnum::COURIER) throw new NotFoundException('Courier not found');
	if ($res->status !== UserStatusEnum::ACTIVE) throw new NotFoundException('Courier is in active');

	$accountings = new AccountingsController($eo->db, 'accountings');
	$accountInfo = $accountings->byOrderIdGet($orderId);
	if (is_null($accountInfo)) throw new NotFoundException('Order not found');
	if ($accountInfo->status === CommonStatusEnum::IN_ACTIVE) throw new NotFoundException('Order already paid');

	$dayshifts = new DayshiftsController($eo->db, 'dayshifts');
	$ds = $dayshifts->activeGet();
	$dayShiftId = 0;
	for ($i = 0, $j = sizeof($ds); $i < $j; $i++) {
		if ($ds[$i]->areaId === $accountInfo->areaId) {
			$dayShiftId = $ds[$i]->id;
			break;
		}
	}

	$dept = $accountInfo->debt - $sum;

	$info = new accountingInfo();
	$info->debt = $dept;
	if ($dept <= 0) {
		$info->status = CommonStatusEnum::IN_ACTIVE;
		$info->finishDate = time();
	}
	if ($dayShiftId) $info->dayShiftIdFinish = $dayShiftId;

	$accountings->update(baseInfo::create($info, array(baseConditionInfo::create('id', $accountInfo->id))));

	$accountingdetails = new AccountingDetailsController($eo->db, 'accountingdetails');
	$info = accountingdetailInfo::create(0, $accountInfo->id, $sum, AccountingDirectionEnum::CREDIT, 'Прием оплаты через терминал');
	$accountingdetails->add(baseInfo::create($info));

	Logs::add($_POST, 'ext.couriers_payment.finish');

	$output = array('success' => 1);

?>