<?php

	require_once __ENGINE		. 'cashermoneyreports.php';
	require_once __ENGINE		. 'dayshifts.php';
	require_once __ENGINE		. 'users.php';

	require_once __ENUMS		. 'userstatus.php';
	require_once __ENUMS		. 'usertype.php';

	$phone = isset($_POST['phone']) ? $_POST['phone'] : null;
	$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
	$sum = isset($_POST['sum']) ? (int)$_POST['sum'] : null;
	if (is_null($phone)) throw new NotFoundException('Phone empty');
	if (is_null($sum)) throw new NotFoundException('Amount empty');

	$users = new UsersController($eo->db, 'users');
	$res = $users->byPhoneGet($phone);
	if (is_null($res)) throw new NotFoundException('Casher not found');
	if ($res->id !== $id) throw new NotFoundException('Casher not found');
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

	$cashermoneyreports = new CasherMoneyReportsController($eo->db, 'cashermoneyreports');
	$info = cashermoneyreportInfo::create(0, $res->areaId, $dayShiftId, $res->id, $res->name, $sum);
	$cashermoneyreports->add(baseInfo::create($info));

	$output = array('success' => 1);

?>