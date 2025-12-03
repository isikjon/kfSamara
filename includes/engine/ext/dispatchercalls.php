<?php

	require_once __ENGINE			. 'events.php';

	require_once __ENUMS			. 'commonstatus.php';
	require_once __ENUMS			. 'eventtype.php';

	class DispatchercallsController extends DispatchercallsBaseController {

		public function newcall($data) {

			$phone = helper::phoneNormalize($data['phone']);
			$key = $data['key'];
			$userId = $data['userId'];

			if ($key !== __PHONER_KEY) {
				header('HTTP/1.0 403 Forbidden');
				echo '{"error":{"message":"You are forbidden","code":2}}';
				exit;
			}
			if (empty($phone)) {
				header('HTTP/1.0 404 Forbidden');
				echo '{"error":{"message":"Wrong phone number","code":1}}';
				exit;
			}

			$dcInfo = new dispatchercallInfo();
			$dcInfo->phone = $phone;
			$dcInfo->userId = $userId;
			$dcInfo->status = CommonStatusEnum::ACTIVE;

			$res = parent::add(baseInfo::create($dcInfo));

			$events = new EventsController($this->conn, 'events');
			$events->add(array('data' => array('userId' => $userId, 'message' => "Входящий звонок с номера $phone", 'type' => EventTypeEnum::CLIENT_CALL)));

		}

	}

?>