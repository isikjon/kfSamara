<?php

	require_once __ENGINE			. 'roles.php';
	require_once __ENGINE			. 'userroles.php';
	require_once __ENGINE			. 'events.php';
	require_once __ENGINE			. 'sms.php';

	require_once __ENUMS			. 'userstatus.php';
	require_once __ENUMS			. 'usertype.php';
	require_once __ENUMS			. 'eventtype.php';

	class UsersController extends UsersBaseController {

		public function byIdGet($id) {
			$res = $this->controller->byIdGet($id);
			Logs::add(null);
			return $res;
		}

		public function byPhoneGet($phone) {
			$res = $this->controller->byPhoneGet($phone);
			Logs::add(null);
			return $res;
		}

		public function login($data) {
			$events = new EventsController($this->conn, 'events');
			$phone = helper::paramGet($data, 'phone');
			$res = parent::get($data);
			if ($res === null || sizeof($res) === 0) {
				Logs::add("Login. User not found for $phone");
				$events->add(array('data' => array('message' => "Попытка входа в систему с телефоном $phone. Пользователь не найден", 'type' => EventTypeEnum::LOGIN)));
				return null;
			}
			$userInfo = $res[0];
			if ($userInfo->status !== UserStatusEnum::ACTIVE) {
				Logs::add("Login. Wrong status for user $phone");
				$status = UserStatusEnum::get($userInfo->status);
				$events->add(array('data' => array('userId' => $userInfo->id, 'message' => "Попытка входа в систему с телефоном $phone. Статус: $status", 'type' => EventTypeEnum::LOGIN)));
				return null;
			}
			$userroles = new UserRolesController($this->conn, 'userroles');
			$baseInfo = baseInfo::create(null, array(baseConditionInfo::create('userId', $userInfo->id)));
			$rls = $userroles->get($baseInfo);
			if ($rls === null || sizeof($rls) === 0) {
				if ($userInfo->type !== UserTypeEnum::ADMIN) {
					Logs::add("Login. Roles not defined");
					$events->add(array('data' => array('userId' => $userInfo->id, 'message' => "Попытка входа в систему с телефоном $phone. Роли не определены", 'type' => EventTypeEnum::LOGIN)));
					return null;
				}
			}
			$userInfo->roles = array();
			$roles = new RolesController($this->conn, 'roles');
			foreach ($rls as $role) {
				$r = $roles->get(baseInfo::create(null, array(baseConditionInfo::create('id', $role->roleId))));
				array_push($userInfo->roles, $r);
			}
			$events->add(array('data' => array('userId' => $userInfo->id, 'message' => "Вход в систему. Успешный вход", 'type' => EventTypeEnum::LOGIN)));
			return $userInfo;
		}

		public function loginSms($data) {
			$events = new EventsController($this->conn, 'events');
			$phone = helper::paramGet($data, 'phone');
			$res = parent::get($data);
			if ($res === null || sizeof($res) === 0) {
				Logs::add("LoginSMS. User not found for $phone");
				$events->add(array('data' => array('message' => "Попытка входа в систему с телефоном $phone. Пользователь не найден", 'type' => EventTypeEnum::LOGIN)));
				return null;
			}
			$userInfo = $res[0];
			if ($userInfo->status !== UserStatusEnum::ACTIVE) {
				Logs::add("LoginSMS. Wrong status for user $phone");
				$status = UserStatusEnum::get($userInfo->status);
				$events->add(array('data' => array('userId' => $userInfo->id, 'message' => "Попытка входа в систему с телефоном $phone. Статус: $status", 'type' => EventTypeEnum::LOGIN)));
				return null;
			}
			if ($userInfo->type !== UserTypeEnum::COURIER && $userInfo->type !== UserTypeEnum::ADMIN && $userInfo->type !== UserTypeEnum::MANAGER) {
				Logs::add("LoginSMS. Wrong user type for $phone, type:$userInfo->type");
				$events->add(array('data' => array('userId' => $userInfo->id, 'message' => "Попытка входа в систему с телефоном $phone. Тип пользователя должен быть COURIER (Курьер) или ADMIN (Адммин)", 'type' => EventTypeEnum::LOGIN)));
				return null;
			}
			$sms = new SmsController($this->conn, 'sms');
			$sms->add(array('data' => array('phone' => $userInfo->phone)));
			$events->add(array('data' => array('userId' => $userInfo->id, 'message' => "Вход в систему. СМС-код отправлен на телефон $phone", 'type' => EventTypeEnum::LOGIN)));
			return $userInfo;
		}

		public function smsCheck($data) {
			$events = new EventsController($this->conn, 'events');
			$phone = helper::paramGet($data, 'phone');
			$userInfo = self::byPhoneGet($phone);
			if ($userInfo === null) {
				Logs::add("SMSCheck. User not found for $phone");
				$events->add(array('data' => array('message' => "Попытка проврки СМС-кода с телефоном $phone. Пользователь не найден", 'type' => EventTypeEnum::LOGIN)));
				return null;
			}
			$sms = new SmsController($this->conn, 'sms');
			$res = $sms->get($data);
			$events->add(array('data' => array('userId' => $userInfo->id, 'message' => $res === null || sizeof($res) === 0 ? "Вход в систему. Неверный код из СМС" : "Вход в систему. Успешный вход", 'type' => EventTypeEnum::LOGIN)));
			return $res === null || sizeof($res) === 0 ? null : $res;
		}

		public function areaClear($data) {
			$res = $this->controller->areaClear($data['id']);
			Logs::add(null);
			return $res;
		}

		public function areaSet($data) {
			$res = $this->controller->areaSet($data['id'], $data['areaId']);
			Logs::add(null);
			return $res;
		}

		public function onlineSet($data) {
			$res = $this->controller->onlineSet($data['id'], $data['online']);
			Logs::add(null);
			return $res;
		}

	}

?>