<?php

	require_once __ENGINE			. 'events.php';
	require_once __ENGINE			. 'sms.php';
	require_once __ENGINE			. 'clientaddresses.php';
	require_once __ENGINE			. 'refusers.php';
	require_once __ENGINE			. 'refuserclients.php';
	require_once __ENGINE			. 'settings.php';
	require_once __ENGINE			. 'clientpromocodes.php';

	require_once __ENUMS			. 'clientstatus.php';
	require_once __ENUMS			. 'eventtype.php';

	class ClientsController extends ClientsBaseController {

		public function byIdsGet($data) {
			$ids = isset($data['ids']) ? join($data['ids'], ',') : null;
			$res = $ids === null ? array() : $this->controller->byIdsGet($ids);
			Logs::add(null);
			return $res;
		}

		public function byIdGet($data) {
			$id = isset($data['id']) ? (int)$data['id'] : 0;
			$res = $this->controller->byIdGet($id);
			if (!is_null($res)) $res->addresses = $this->addressesesGet($id);
			Logs::add(null);
			return $res;
		}

		public function byIdGetLite($id) {
			$res = $this->controller->byIdGet($id);
			Logs::add(null);
			return $res;
		}

		public function byPhoneGet($data) {
			$phone = isset($data['phone']) ? $data['phone'] : '';
			$res = $this->controller->byPhoneGet($phone);
			if (!is_null($res)) $res->addresses = $this->addressesesGet($res->id);
			Logs::add(null);
			return $res;
		}

		public function byPhoneGetLite($phone) {
			$res = $this->controller->byPhoneGet($phone);
			Logs::add(null);
			return $res;
		}

		public function loginCheck($data) {
			$login = helper::paramDataGet($data, 'login');
			var_dump($login);
		}

		public function login($data) {
			$key = helper::paramDataGet($data, 'key');
			$token = helper::paramDataGet($data, 'token');
			$action = helper::paramDataGet($data, 'action');
			$events = new EventsController($this->conn, 'events');
			$phone = helper::paramGet($data, 'phone');
			if ($key !== __SMS_KEY) throw new Exception('SMS Error. Key is not valid');
			//$ch = curl_init();
			//curl_setopt($ch, CURLOPT_URL, __RECAPTCHA_V3_URL);
			//curl_setopt($ch, CURLOPT_POST, 1);
			//curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query(array('secret' => __RECAPTCHA_V3_SECRET_KEY_BACK, 'response' => $token)));
			//curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			//$response = curl_exec($ch);
			//curl_close($ch);
			//$res = json_decode($response, true);
			// verify the response
			//if($res['success'] === true && $res['action'] === $action && $res['score'] >= 0.5) {
				$res = parent::get($data);
				if ($res === null || sizeof($res) === 0) {
					Logs::add("Login. Client not found for $phone");
					$events->add(array('data' => array('message' => "Попытка входа клиента с телефоном $phone. Клиент не найден", 'type' => EventTypeEnum::LOGIN)));
					$clientInfo = new clientInfo();
					$clientInfo->phone = $phone;
				} else {
					$clientInfo = $res[0];
					if ($clientInfo->status !== ClientStatusEnum::ACTIVE) {
						Logs::add("Login. Wrong status for client $phone");
						$status = ClientStatusEnum::get($clientInfo->status);
						$events->add(array('data' => array('message' => "Попытка входа клиента с телефоном $phone. Статус: $status", 'type' => EventTypeEnum::LOGIN)));
						return null;
					}
				}
				$sms = new SmsController($this->conn, 'sms');
				$sms->add(array('data' => array('phone' => $clientInfo->phone)));
				$events->add(array('data' => array('message' => "Вход клиента. СМС-код отправлен на телефон $phone", 'type' => EventTypeEnum::LOGIN)));
				return $clientInfo;
			//} else {
			//	Logs::add($res, 'clients.login');
			//	throw new Exception('SMS Error. Token is not valid');
			//}
		}

		public function smsCheck($data) {
			$events = new EventsController($this->conn, 'events');
			$phone = helper::paramGet($data, 'phone');
			$clientInfo = self::byPhoneGetLite($phone);
			$code = helper::paramGet($data, 'refcode');
			foreach ($data['conditions'] as $key => $condition) {
				if (isset($condition['k']) && $condition['k'] === 'refcode') {
					unset($data['conditions'][$key]);
				}
			}
			if ($clientInfo === null) {
				Logs::add("SMSCheck. Client not found for $phone");
				$events->add(array('data' => array('message' => "Попытка проврки СМС-кода с телефоном $phone. Клиент не найден", 'type' => EventTypeEnum::LOGIN)));
			}
			$sms = new SmsController($this->conn, 'sms');
			$res = $sms->get($data);
			if ($res === null || sizeof($res) === 0) {
				$events->add(array('data' => array('message' => "Вход клиента. Неверный код из СМС", 'type' => EventTypeEnum::LOGIN)));
				return null;
			}
			if ($clientInfo === null) {
				$clientInfo = new clientInfo();
				$clientInfo->phone = $phone;
				$clientInfo->status = ClientStatusEnum::ACTIVE;
				$res = parent::add(baseInfo::create($clientInfo));
				$clientInfo->id = (int)$res['id'];

				try {
					if(isset($code) && $code !== '') {
						$refUsersController = new RefusersController($this->conn, 'refusers');
						$conditions = [ 'conditions' => [[ 'k' => 'code', 'v' => mb_strtoupper($code) ]]];
						$refUser = $refUsersController->get($conditions);

						if(count($refUser) > 0) {
							$refUser = reset($refUser);
			
							$refuserclientInfo = refuserclientInfo::create(0, $refUser->id, $res['id'], 'Клиент №' . $res['id'], $phone, time());
							
							$refuserclientController = new RefuserclientsController($this->conn, 'refuserclients');
							$resClient = $refuserclientController->add(baseInfo::create($refuserclientInfo));

							$settings = new SettingsController($this->conn, 'settings');

							$settingDiscount = $settings->get([
								'conditions' => [
									[
										'k' => 'code',
										'v' => 'ref-client-discount'
									]
								]
							]);

							if(!empty($settingDiscount) && count($settingDiscount)) {
								$settingDiscount = reset($settingDiscount);
								$settingDiscount = $settingDiscount->value;
							} else {
								return null;
							}

							$settingDays = $settings->get([
								'conditions' => [
									[
										'k' => 'code',
										'v' => 'ref-client-days'
									]
								]
							]);

							if(!empty($settingDays) && count($settingDays)) {
								$settingDays = reset($settingDays);
								$settingDays = $settingDays->value;
							} else {
								return null;
							}

							if(isset($resClient['id'])) {
								$dateTill = time() + (86400 * $settingDays);
								$promocode = clientpromocodInfo::create(0, $res['id'], null, $refUser->code, $settingDiscount, 1, 1, 1, null, null, $dateTill);
								$promocodes = new ClientpromocodesController($this->conn, 'clientpromocodes');
								$respromo = $promocodes->add($promocode);

								if(empty($respromo['id'])) {
									return null;
								}
							}
						}
					}
				} catch (Exception $e) {
					print_r($e);
				}

				$events->add(array('data' => array('message' => "Регистрация клиента с телефоном $phone", 'type' => EventTypeEnum::CLIENT)));
				cookies::set('user_id', $clientInfo->id);
			}
			cookies::set('user_id', $clientInfo->id);

			// for login
			// if(isset($code) && $code !== '') {
			// 	$refUsersController = new RefusersController($this->conn, 'refusers');
			// 	$conditions = [ 'conditions' => [[ 'k' => 'code', 'v' => mb_strtoupper($code) ]]];
			// 	$refUser = $refUsersController->get($conditions);

			// 	if(count($refUser) > 0) {
			// 		$refUser = reset($refUser);
	
			// 		$refuserclientInfo = refuserclientInfo::create(0, $refUser->id, $res['id'], 'Клиент №' . $res['id'], $phone, '');
					
			// 		$refuserclientController = new RefuserclientsController($this->conn, 'refuserclients');
			// 		$resClient = $refuserclientController->add(baseInfo::create($refuserclientInfo));
			// 	}
			// }

			$events->add(array('data' => array('message' => "Вход клиента. Успешный вход", 'type' => EventTypeEnum::LOGIN)));

			return $clientInfo;
		}

		public function find($data) {
			$search = isset($data['text']) ? $data['text'] : null;
			$status = isset($data['status']) ? $data['status'] : ClientStatusEnum::ACTIVE;
			$clients = null;
			if (!empty($search)) {
				$clients = $this->controller->find($search, $status);
				if (sizeof($clients) > 0) {
					foreach ($clients as $client) $client->addresses = $this->addressesesGet($client->id);
				}
			}
			return $clients;
		}

		public function newGet() {
			$res = $this->controller->newGet();
			Logs::add(null);
			return $res;
		}

		public function newTodayGet() {
			$res = $this->controller->newTodayGet();
			Logs::add(null);
			return $res;
		}

		// functions
		private function addressesesGet($clientId) {
			$clientaddresses = new ClientAddressesController($this->conn, 'clientaddresses');
			$adrs = $clientaddresses->get(baseInfo::create(null, array(baseConditionInfo::create('clientId', $clientId)), array(baseOrderInfo::create('status', BaseOrderTypeEnum::DESC))));
			return $adrs;
		}

	}

?>