<?php

	require_once __ENGINE		. 'cashermoneyreports.php';
	require_once __ENGINE		. 'dayshiftcashreports.php';
	require_once __ENGINE		. 'dayshifts.php';
	require_once __ENGINE		. 'users.php';

	require_once __ENUMS		. 'orderstatus.php';
	require_once __ENUMS		. 'userstatus.php';
	require_once __ENUMS		. 'usertype.php';

	$statuses = array(
		OrderStatusEnum::OPERATOR_WAIT,
		OrderStatusEnum::COOK_WAIT,
		OrderStatusEnum::COOK_ACCEPTED,
		OrderStatusEnum::COOK_DONE,
		OrderStatusEnum::COLLECTOR_WAIT,
		OrderStatusEnum::COLLECTOR_ACCEPTED,
		OrderStatusEnum::COLLECTOR_DONE,
		OrderStatusEnum::LOGIST_WAIT,
		OrderStatusEnum::LOGIST_ACCEPTED,
		OrderStatusEnum::LOGIST_DONE,
		OrderStatusEnum::COURIER_WAIT,
		OrderStatusEnum::COURIER_ACCEPTED,
		OrderStatusEnum::COURIER_IN_ROUTE,
		OrderStatusEnum::COURIER_DONE,
		OrderStatusEnum::FINISH,
		OrderStatusEnum::ARCHIVE
	);

	$phone = isset($_POST['phone']) ? $_POST['phone'] : null;
	if (is_null($phone)) throw new NotFoundException('Phone empty');

	$users = new UsersController($eo->db, 'users');
	$res = $users->byPhoneGet($phone);
	if (is_null($res)) throw new NotFoundException('Casher not found');
	if ($res->type !== UserTypeEnum::OPERATOR) throw new NotFoundException('Casher not found');
	if ($res->status !== UserStatusEnum::ACTIVE) throw new NotFoundException('Casher is in active');

	$dayshifts = new DayshiftsController($eo->db, 'dayshifts');
	$ds = $dayshifts->activeGet();

	$dayShiftId = 0;
	for ($i = 0, $j = sizeof($ds); $i < $j; $i++) {
		if ($ds[$i]->areaId === $res->areaId) {
			$dayShiftId = $ds[$i]->id;
			break;
		}
	}

	$day = time();

	$sum = 0;
	$dayShiftReports = new DayShiftCashReportsController($eo->db, 'dayshiftcashreports');
	$report = $dayShiftReports->get(array('conditions' => array(array('k' => 'areaId', 'v' => $res->areaId), array('k' => 'dayShiftId', 'v' => $dayShiftId))));
	if (sizeof($report)) {
		$report = $report[0];
		$sum = $report->amount;

		$cashermoneyreports = new CasherMoneyReportsController($eo->db, 'cashermoneyreports');
		$oldreports = $cashermoneyreports->get(array('conditions' => array(array('k' => 'areaId', 'v' => $res->areaId), array('k' => 'userId', 'v' => $res->id), array('k' => 'dayShiftId', 'v' => $dayShiftId))));
		$sumold = 0;
		for ($i = 0, $j = sizeof($oldreports); $i < $j; $i++)
			$sumold += $oldreports[$i]->amount;

		$sum = $sum - $sumold;
	}
	else throw new ExitException('Касса не закрыта!');

	if ($sum === 0) throw new ExitException('Долгов нет');
	if ($sum < 0) throw new ExitException('Долг кассиру ' . abs($sum) . ' руб.');

	$output = array('name' => $res->name, 'id' => $res->id, 'phone' => $res->phone, 'areaId' => $res->areaId, 'online' => $res->online, 'sum' => $sum);

?>