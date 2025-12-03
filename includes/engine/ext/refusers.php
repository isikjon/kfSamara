<?php

	require_once __ENGINE			. 'events.php';

	require_once __ENUMS			. 'userstatus.php';
	require_once __ENUMS			. 'eventtype.php';

	require_once __ENGINE			. 'refuserrequests.php';
	require_once __ENGINE			. 'refuserorders.php';
	require_once __ENGINE			. 'refuserclients.php';
	require_once __ENGINE			. 'refcalls.php';
	require_once __ENGINE			. 'refnotifications.php';
	require_once __ENGINE			. 'orders.php';
	require_once __ENGINE			. 'settings.php';

	use Firebase\JWT\JWT;

	class RefusersController extends RefusersBaseController {

		private $key = __REF_SECRET_KEY;
		private $keyTTL = __REF_SECRET_TTL;
		
		public function byIdGet($id) {
			$res = $this->controller->byIdGet($id);
			Logs::add(null);

			return $res;
		}

		public function getSellerPercent() {
			$settings = new SettingsController($this->conn, 'settings');
			$set = $settings->byCodeGet('ref-seller-percent');
			$percent = isset($set) && $set->value ? (int)$set->value : 1;

			return $percent;
		}

		public function addOrder($data) {
			$orderId = helper::paramDataGet($data, 'id');

			$orders = new OrdersController($this->conn, 'orders');

			if(empty($orderId)) {
				http_response_code(200);
	
				return [ 'error' => 'Не передан ID заказа' ]; 
			}

			$resultOrders = $orders->get([
				'conditions' => [
					[
						'k' => 'id', 'v' => $orderId
					]
				]
			]);

			if(!count($resultOrders)) {
				http_response_code(200);
	
				return [ 'error' => 'Не существующий заказ' ]; 
			}

			$order = reset($resultOrders);

			$clientId = $order->clientId;

			if(empty($clientId)) {
				http_response_code(200);
	
				return [ 'error' => 'Не найден ID клиента' ]; 
			}

			$clients = new RefuserclientsController($this->conn, 'refuserclients');

			$resultClients = $clients->get([
				'conditions' => [
					[
						'k' => 'clientId', 'v' => $clientId
					]
				]
			]);

			if(empty($resultClients)) {
				http_response_code(200);
	
				return [ 'error' => 'Клиент не найден' ]; 
			}

			$client = reset($resultClients);

			$refUserId = $client->refUserId;

			if(empty($refUserId)) {
				http_response_code(200);
	
				return [ 'error' => 'Пользователь реферальной системы не найден' ]; 
			}

			$settings = new SettingsController($this->conn, 'settings');
			$set = $settings->byCodeGet('ref-seller-percent');
			$percent = isset($set) && $set->value ? (int)$set->value : 1;

			$amount = round($order->priceFull * ($percent / 100));

			$callInfo = refuserorderInfo::create(0, $refUserId, $clientId, $client->clientName, $orderId, $order->priceFull, $percent, $amount, time());

			$controller = new RefuserordersController($this->conn, 'refuserorders');
			$res = $controller->add(baseInfo::create($callInfo));

			if(isset($res) && isset($res['id'])) {
				$this->addNotificationFunc($refUserId, 'Начисление нового бонуса за заказ вашего реферала: <b>+' . $amount . '.00 руб</b>.');

				return [
					'success' => 'Реферальный бонус был зачислен'
				];
			}

			http_response_code(401);

			return [ 'error' => 'Ошибка при сохранении реферального бонуса' ];
		}

		public function addRequest($data) {
			$user = $this->userMe($data);
			$amount = helper::paramDataGet($data, 'amount');
            $method = helper::paramDataGet($data, 'method');
            $walletNumber = helper::paramDataGet($data, 'number');
			//$comment = helper::paramDataGet($data, 'number');
            $comment = "";

			if(!isset($user->id)) {
				http_response_code(401);

				return [ 'error' => 'Не авторизирован' ];
			}

			$id = $user->id;

			$balance = $this->getBalanceByID($data);

			if($balance['amount'] < $amount) {
				http_response_code(200);

				return [ 'message' => 'Недостаточно средств' ]; 
			}

            $methods = [
                1 => [
                    "name" => "Qiwi",
                    "description" => "Qiwi кошелек"
                ],
                2 => [
                    "name" => "Card",
                    "description" => "Банковская карта"
                ],
                3 => [
                    "name" => "Phone",
                    "description" => "Баланс телефона"
                ]
            ];

            if(!isset($methods[$method])) {
                http_response_code(200);

                return [
                    'message' => 'Не выбран реквизит'
                ];
            }

			$callInfo = refuserrequestInfo::create(0, $id, $amount, $comment, 0, time(), $method, $walletNumber);

			$controller = new RefuserrequestsBaseController($this->conn, 'refuserrequests');
			$res = $controller->add(baseInfo::create($callInfo));

			if($res !== null && isset($res['id']) && $res['id'] > 0) {
				$this->addNotificationFunc($id, 'Запрос на вывод средств успешно создан. Номер заявки #' . $res['id'] . '. Карта: ' . $comment . '. Сумма: ' . $amount . '.00 руб.');

				return $res;
			}
	
			http_response_code(200);

			return [ 'message' => 'Ошибка при выводе средств' ];
		}

		public function mb_ucfirst($string, $encoding = 'UTF-8') {
			$firstChar = mb_substr($string, 0, 1, $encoding);
			$rest = mb_substr($string, 1, mb_strlen($string, $encoding) - 1, $encoding);
		
			return mb_strtoupper($firstChar, $encoding) . $rest;
		}

		public function updateUser($data) {
			$user = $this->userMe($data);

			if(!isset($user->id)) {
				http_response_code(401);

				return [ 'error' => 'Неавторизированный запрос' ];
			}

			$name = helper::paramDataGet($data, 'name');
			$phone = helper::paramDataGet($data, 'phone');
			$email = helper::paramDataGet($data, 'email');
			$username = helper::paramDataGet($data, 'username');

			$name = trim(preg_replace('/\s+/', ' ', $name));
			$words = explode(" ", $name);
			$words = array_map([$this, 'mb_ucfirst'], $words);
			$name = implode(" ", $words);

			$errors = [];

			if(empty($name)) {
				$errors['name'] = "Ошибка: Поле 'name' отсутствует или пусто.";
			}
			
			if(empty($phone)) {
				$errors['phone'] = "Ошибка: Поле 'phone' отсутствует или пусто.";
			}
			
			if(empty($email)) {
				$errors['email'] = "Ошибка: Поле 'email' отсутствует или пусто.";
			}
			
			if (empty($username)) {
				$errors['username'] = "Ошибка: Поле 'username' отсутствует или пусто.";
			}

			$sql = "SELECT Username, Name, Phone, Email FROM refusers WHERE (Username = '" . $username . "' OR Phone = '" . $phone . "' OR Email = '" . $email . "') AND Id <> " . $user->id;
			$result = $this->conn->query($sql);

			if ($result) {
				while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
					if ($row['Username'] === $username) {
						$errors['username'] = "Ошибка: Пользователь с таким Логином уже существует.";
					}

					if ($row['Phone'] === $phone) {
						$errors['phone'] = "Ошибка: Пользователь с таким Номером телефона уже существует.";
					}

					if ($row['Email'] === $email) {
						$errors['email'] = "Ошибка: Пользователь с такой Почтой уже существует.";
					}
				}
			}
			

			if (count($errors) > 0) {
				http_response_code(200);

				return [ 'error' => 'Произошла ошибка', 'fields' => $errors ];
			}

			try {
				parent::update([
					'conditions' => [
						[
							'k' => 'id',
							'v' => $user->id
						]
					],
					'data' => [
						'name'     => $name,
						'phone'    => $phone,
						'email'    => $email,
						'username' => $username
					]
				]);

				http_response_code(200);

				return [ 'success' => 'Пользователь обновлен' ];
			} catch (Exception $e) {
				http_response_code(200);

				return [ 'error' => 'Во время сохранения произошла ошибка' . $e->getMessage() ];
			}

		}

		public function getReferals($data) {
			$user = $this->userMe($data);

			if(!isset($user->id)) {
				http_response_code(401);

				return [ 'error' => 'Не авторизирован' ];
			}

			$db = $this->conn;

			$query = 'SELECT rc.ClientId as clientId, rc.RefUserId as refUserId, rc.ClientName as clientName, rc.dateCreate as dateCreate, COUNT(ro.Id) AS orderCount
			FROM refuserclients rc
			LEFT JOIN refuserorders ro ON rc.ClientId = ro.ClientId WHERE rc.RefUserId="' . $user->id . '" GROUP BY rc.Id';

			$res = $db->query(
				$query
			);

			$result = [];

			while($row = $res->fetch(PDO::FETCH_ASSOC)) {
				$row['dateCreate'] = date('d.m.Y', $row['dateCreate']);
				$result[] = $row;
			}

			return $result;
		}

		public function getBalanceByUserIDs($data) {
			$ids = helper::paramDataGet($data, 'ids');

			$result = [];

			foreach ($ids as $key => $id) {
				$refUserClients = new RefuserclientsController($this->conn, 'refuserclients');
				$refUserorders = new RefuserordersController($this->conn, 'refuserorders');
	
				$conditions = [
					[
						'k' => 'refUserId', 'v' => $id
					]
				];
	
				$clients = $refUserClients->get(
					[
						'conditions' => $conditions
					]
				);
	
				$orders = $refUserorders->get(
					[
						'conditions' => $conditions
					]
				);
	
				/**
				 * 0 - Создан
				 * 1 - Завершен
				 * 2 - Отклонен
				 */
	
				$sql = "SELECT * FROM refuserrequests WHERE RefUserId=$id AND (Status = 1 OR Status = 0)";
	
				$requestresult = $this->conn->query($sql);
				
				$requests = [];
	
				while ($row = $requestresult->fetch(PDO::FETCH_ASSOC)) {
					$requests[] = $row;
				}
	
				$order_amounts = array_map(function ($order) {
					return isset($order->amount) ? $order->amount : 0;
				}, $orders);
	
				$ordersAmount = array_sum($order_amounts);
	
				$requests_amounts = array_map(function ($request) {
					return isset($request['Amount']) ? $request['Amount'] : 0;
				}, $requests);
	
				$requestsAmount = array_sum($requests_amounts);
				
				$sum = $ordersAmount - $requestsAmount;

				$result[] = [
					'id' => $id,
					'orders'   => $orders,
					'requests' => $requests,
					'amount'   => $sum,
					'clients'  => $clients,
					'token' => helper::paramDataGet($data, 'token')
				];
			}

			return $result;
		}

		public function getNewNotifications($data) {
			return $this->getAllNotifications($data, true);
		}
	
		public function getNotifications($data) {
			return $this->getAllNotifications($data);
		}

		public function getAllNotifications($data, $new = false) {
			$user = $this->userMe($data);
			$limits = helper::paramDataGet($data, 'limits');

			if(!isset($user->id)) {
				http_response_code(401);

				return [ 'error' => 'Не авторизирован' ];
			}

			try {
				$id = $user->id;

				$conditions = [
					[ 'k' => 'refUserId', 'v' => $id ],
					[ 'k' => 'dateCreate', 'v' => time() - 86400 * 7, 'op' => 3 ]
				];

				if($new) {
					$conditions[] = [ 'k' => 'status', 'v' => 0 ];
				}

				$refNotifications = new RefnotificationsController($this->conn, 'refnotifications');

				$query = [
					'conditions' => $conditions,
					'limits' => $limits,
					'orders' => [['k' => 'dateCreate', 'isd' => 1]]
				];

				$res = $refNotifications->get($query);
				
				if(count($res) && !$new) {
					$ids = [];

					foreach ($res as $not) {
						if($not->status === 0) {
							$ids[] = $not->id;
						}
					}

					if(count($ids)) {
						$sql = 'UPDATE `refnotifications` SET `Status` = "1" WHERE Id IN (' . implode(', ', array_map('intval', $ids)) . ')';

						$this->conn->query($sql);
					}
				}

				return $res;
			} catch(Exception $e) {
				if(!isset($user->id)) {
					http_response_code(401);

					return [ 'error' => $e->getMessage() ];
				}
			}
		}

		public function addNotificationFunc($refUserId, $message) {
			return $this->addNotification([
				'data' => [
					'id' => $refUserId,
					'message' => $message
				]
			]);
		}

		public function addNotification($data) {
			$id = helper::paramDataGet($data, 'id');
			$message = helper::paramDataGet($data, 'message');

			$noteInfo = refnotificationInfo::create(0, $id, $message, 0, time());

			$controller = new RefnotificationsBaseController($this->conn, 'refnotifications');
			$res = $controller->add(baseInfo::create($noteInfo));

			if($res['id']) {
				return $res;
			}

			http_response_code(500);

			return [ 'error' => 'Уведомление не отправлено' ];
		}

		public function getBalanceByID($data) {
			$user = $this->userMe($data);

			if(!isset($user->id)) {
				http_response_code(401);

				return [ 'error' => 'Не авторизирован' ];
			}

			$id = $user->id;

			$refUserClients = new RefuserclientsController($this->conn, 'refuserclients');
			$refUserorders = new RefuserordersController($this->conn, 'refuserorders');

			$conditions = [
				[ 'k' => 'refUserId', 'v' => $id ]
			];

			$clients = $refUserClients->get(
				[
					'conditions' => $conditions
				]
			);

			$orders = $refUserorders->get(
				[
					'conditions' => $conditions
				]
			);

			
			$sql = "SELECT RefUserId as refUserId, Amount as amount, DateCreate as dateCreate, Comment as comment, Id as id, Method as method, WalletNumber as walletNumber, `Status` as `status` FROM refuserrequests WHERE RefUserId=$id AND (Status = 1 OR Status = 0)";
	
			$requestresult = $this->conn->query($sql);
			
			$requests = [];

			while ($row = $requestresult->fetch(PDO::FETCH_ASSOC)) {
				$row['dateCreate'] = gmdate('d.m.Y', $row['dateCreate']);
				$requests[] = $row;
			}

			/**
			 * 0 - Создан
			 * 1 - Завершен
			 * 2 - Отклонен
			 * 
			 */

			$order_amounts = array_map(function ($order) {
				return isset($order->amount) ? $order->amount : 0;
			}, $orders);

			$ordersAmount = array_sum($order_amounts);

			$requests_amounts = array_map(function ($request) {
				return isset($request['amount']) ? $request['amount'] : 0;
			}, $requests);

			$requestsAmount = array_sum($requests_amounts);

			$sum = $ordersAmount - $requestsAmount;
			
			// $result = [
			// 	'orders'   => $orders,
			// 	'requests' => $requests,
			// 	'amount'   => $sum,
			// 	'clients'  => $clients,
			// 	'token' => helper::paramDataGet($data, 'token')
			// ];

			// print_r($result);

			return [
				'orders'   => $orders,
				'requests' => $requests,
				'amount'   => $sum,
				'clients'  => $clients,
				'token' => helper::paramDataGet($data, 'token')
			];
		}

		public function formatPhoneNumber($phoneNumber) {
			$digits = preg_replace('/\D/', '', $phoneNumber);

			$formattedNumber = '+7 (' . substr($digits, 1, 3) . ') ' . substr($digits, 4, 3) . '-' . substr($digits, 7, 2) . '-' . substr($digits, 9, 2);
		
			return $formattedNumber;
		}

		public function generateToken($userId) {
			$userData = [
    			'userId' => $userId
			];

			$token = JWT::encode($userData, $this->key, 'HS256');

			$tokenExpireTime = time() + $this->keyTTL;
			
			$tokenData = [
    			'token' => $token,
    			'expires_at' => $tokenExpireTime,
			];

			return $tokenData;
		}

		public function userMe($data) {
			$token = helper::paramDataGet($data, 'token');
			
			if (!isset($token) || !$token || $token === '') {
				http_response_code(401);

				return [ 'error' => 'Не авторизирован' ];
			}

			try {
				$decodedToken = JWT::decode($token, $this->key, ['HS256']);
				
				$userData = (array) $decodedToken;

				$user = $this->byIdGet($userData['userId']);

				if ($user) {
					return $user;
				} else {
					http_response_code(401);

					return [ 'error' => 'Не авторизирован' ];
				}

			} catch (Exception $e) {
				http_response_code(401);

				return [ 'error' => 'Ошибка аутентификации: ' . $e->getMessage() ];
			}
		}

		public function login($data) {
			$events = new EventsController($this->conn, 'events');
			$username = helper::paramDataGet($data, 'username');
			$password = helper::paramDataGet($data, 'password');

			if (empty($username)) {
				Logs::add(sprintf('Refs Login. RefUser login is empty'));

				throw new ArgumentException('Логин пользователя не задан');
			}

			if (empty($password)) {
				Logs::add(sprintf('Refs Login. RefUser password is empty'));

				throw new ArgumentException('Пароль не задан');
			}

			$res = $this->userGet($username, $password, 0, false);

			if (empty($res)) {
				$res = $this->userGet($username, $password, 1, false);

				if (empty($res)) {
					$res = $this->userGet($username, $password, 2, false);
				}
			}

			if ($res === null || sizeof($res) === 0) {
				Logs::add(sprintf('Refs Login. RefUser not found for %s / %s', $username, $password));
				$events->add(array('data' => array('message' => "Попытка входа в систему с именем пользователя $username. Пользователь не найден", 'type' => EventTypeEnum::LOGIN)));

				throw new NotFoundException('Пользователь не найден');
			}

			$userInfo = $res[0];

			if ($userInfo->status !== UserStatusEnum::ACTIVE) {
				Logs::add("Refs Login. Wrong status for ref.user $username");

				$status = UserStatusEnum::get($userInfo->status);
				$events->add(array('data' => array('message' => "Попытка входа в систему с именем пользователя $username. Статус: $status", 'type' => EventTypeEnum::LOGIN)));

				throw new ForbiddenException('Пользователь не активен');
			}

			$events->add(array('data' => array('message' => "Вход в систему. Успешный вход", 'type' => EventTypeEnum::LOGIN)));

			$userInfo->token = $this->generateToken($userInfo->id);

			return $userInfo;
		}

		public function addCallback($data) {
			$events = new EventsController($this->conn, 'events');
			$email = strtolower(helper::paramDataGet($data, 'email'));
			$phone = helper::paramDataGet($data, 'phone');
			$name = helper::paramDataGet($data, 'name');
			$name = trim(preg_replace('/\s+/', ' ', $name));
			$words = explode(" ", $name);
			$words = array_map([$this, 'mb_ucfirst'], $words);
			$name = implode(" ", $words);

			$res = $this->callGet($email, 0);

			if (empty($res)) {
				$res = $this->callGet($phone, 1);
			}

			if ($res !== null && sizeof($res) > 0) {
				Logs::add(sprintf('Refs Register. RefUser already exists for %s', $email));
				
				$res = reset($res);

				if($email === $res->email) {
					$events->add(array('data' => array('message' => "Попытка регистрации в системе с почтой пользователя $email. Форма уже была отправлена", 'type' => EventTypeEnum::LOGIN)));
	
					http_response_code(500);
	
					return [ 'message' => 'Форма для почты ' . $email . ' уже была отправлена. Вы можете попробовать ещё раз ' . round(($res->dateCreate + 300 - time()) / 60) . ' мин', 'field' => 'email' ];
				}

				if($phone === $res->phone) {
					$events->add(array('data' => array('message' => "Попытка регистрации в системе с телефоном пользователя $phone. Форма уже была отправлена", 'type' => EventTypeEnum::LOGIN)));
	
					http_response_code(500);

					return [ 'message' => 'Форма для номера ' . $this->formatPhoneNumber($phone) . ' уже была отправлена. Вы можете попробовать ещё раз через ' . round(($res->dateCreate + 300 - time()) / 60) . ' мин', 'field' => 'email' ];
				}

				throw new ArgumentException('Пользователь уже существует');
			}

			if (empty($email)) {
				Logs::add(sprintf('Refs Register. RefUser email is empty'));

				throw new ArgumentException('Email не задан');
			}

			if (empty($phone)) {
				Logs::add(sprintf('Refs Register. RefUser phone is empty'));

				throw new ArgumentException('Телефон не задан');
			}

			if (empty($name)) {
				Logs::add(sprintf('Refs Register. RefUser name is empty'));

				throw new ArgumentException('Имя не задано');
			}

			$callInfo = refcallInfo::create(0, $name, $phone, $email, 0);

			$controller = new RefcallsBaseController($this->conn, 'refcalls');
			$res = $controller->add(baseInfo::create($callInfo));

			$callInfo->id = (int)$res['id'];

			$events->add(array('data' => array('message' => "Регистрация обратного звонка пользователя {$name} {$phone} {$email}", 'type' => EventTypeEnum::CLIENT)));

			return $callInfo;
		}

		public function register($data) {
			$events = new EventsController($this->conn, 'events');
			$username = strtolower(helper::paramDataGet($data, 'login'));
			$password = helper::paramDataGet($data, 'password');
			$email = strtolower(helper::paramDataGet($data, 'email'));
			$phone = helper::paramDataGet($data, 'phone');
			$name = helper::paramDataGet($data, 'name');
			$name = trim(preg_replace('/\s+/', ' ', $name));
			$words = explode(" ", $name);
			$words = array_map('ucfirst', $words);
			$name = implode(" ", $words);

			$res = $this->userGet($username, $password, 0, true);

			if (empty($res)) {
				$res = $this->userGet($email, $password, 1, true);

				if (empty($res)) {
					$res = $this->userGet($phone, $password, 2, true);
				}
			}

			if ($res !== null && sizeof($res) > 0) {
				Logs::add(sprintf('Refs Register. RefUser already exists for %s', $username));
				
				$res = reset($res);

				if($username === $res->username) {
					$events->add(array('data' => array('message' => "Попытка регистрации в системе с именем пользователя $username. Пользователь уже существует", 'type' => EventTypeEnum::LOGIN)));
	
					return [ 'message' => 'Пользователь с логином ' . $username . ' уже существует', 'field' => 'login' ];
				}

				if($email === $res->email) {
					$events->add(array('data' => array('message' => "Попытка регистрации в системе с почтой пользователя $email. Пользователь уже существует", 'type' => EventTypeEnum::LOGIN)));
	
					return [ 'message' => 'Пользователь с почтой ' . $email . ' уже существует', 'field' => 'email' ];
				}

				if($phone === $res->phone) {
					$events->add(array('data' => array('message' => "Попытка регистрации в системе с телефоном пользователя $phone. Пользователь уже существует", 'type' => EventTypeEnum::LOGIN)));
	
					http_response_code(500);

					return [ 'message' => 'Пользователь с телефоном ' . $this->formatPhoneNumber($phone) . ' уже существует', 'field' => 'phone' ];
				}

				throw new ArgumentException('Пользователь уже существует');
			}

			if (empty($username)) {
				Logs::add(sprintf('Refs Register. RefUser username is empty'));

				throw new ArgumentException('Имя пользователя не задано');
			}

			if (empty($password)) {
				Logs::add(sprintf('Refs Register. RefUser password is empty'));

				throw new ArgumentException('Пароль не задан');
			}

			if (empty($email)) {
				Logs::add(sprintf('Refs Register. RefUser email is empty'));

				throw new ArgumentException('Email не задан');
			}

			if (empty($phone)) {
				Logs::add(sprintf('Refs Register. RefUser phone is empty'));
				throw new ArgumentException('Телефон не задан');
			}

			if (empty($name)) {
				Logs::add(sprintf('Refs Register. RefUser name is empty'));

				throw new ArgumentException('Имя не задано');
			}

			$userInfo = refUserInfo::create(0, $name, $phone, $email, $username, $password, strtoupper(helper::generateCode(10)), UserStatusEnum::ACTIVE);

			$res = parent::add(baseInfo::create($userInfo));

			$userInfo->id = (int)$res['id'];
			$userInfo->token = $this->generateToken($userInfo->id);

			$events->add(array('data' => array('message' => "Регистрация реф.пользователя с именем пользователя $username", 'type' => EventTypeEnum::CLIENT)));

			try {
				$this->addNotificationFunc($userInfo->id, 'Добро пожаловать на реферальной системе КФ Холдинг');
			} catch (Exception $e) {
				print_r($e->getMessage());
			}

			return $userInfo;
		}

		// private
		// types 0 - username, 1 - email, 2 - phone

		private function userGet($value, $password, $type = 0, $withoutPassword = false) {
			if($withoutPassword) {
				switch ($type) {
					case 1:
						return parent::get(array('conditions' => array(array('k' => 'email', 'v' => $value))));
					
					case 2:
						return parent::get(array('conditions' => array(array('k' => 'phone', 'v' => $value))));
	
					case 0:
					default:
						return parent::get(array('conditions' => array(array('k' => 'username', 'v' => $value))));
				}
			}

			switch ($type) {
				case 1:
					return parent::get(array('conditions' => array(array('k' => 'email', 'v' => $value), array('k' => 'password', 'v' => $password))));
				
				case 2:
					return parent::get(array('conditions' => array(array('k' => 'phone', 'v' => $value), array('k' => 'password', 'v' => $password))));

				case 0:
				default:
					return parent::get(array('conditions' => array(array('k' => 'username', 'v' => $value), array('k' => 'password', 'v' => $password))));
			}
		}

		private function callGet($value, $type = 0) {
			$controller = new RefcallsBaseController($this->conn, 'refcalls');

			switch ($type) {
				case 0:
					return $controller->get(array('conditions' => array(array('k' => 'email', 'v' => $value), ['k' => 'dateCreate', 'v' => time() - 300, 'op' => BaseConditionOperationTypeEnum::MORE]), 'orders' => array(array('k' => 'dateCreate', 'isd' => BaseOrderTypeEnum::ASC))));
				
				case 1:
					return $controller->get(array('conditions' => array(array('k' => 'phone', 'v' => $value), ['k' => 'dateCreate', 'v' => time() - 300, 'op' => BaseConditionOperationTypeEnum::MORE]), 'orders' => array(array('k' => 'dateCreate', 'isd' => BaseOrderTypeEnum::ASC))));

				default:
					return $controller->get(array('conditions' => array(array('k' => 'email', 'v' => $value), ['k' => 'dateCreate', 'v' => time() - 300, 'op' => BaseConditionOperationTypeEnum::MORE]), 'orders' => array(array('k' => 'dateCreate', 'isd' => BaseOrderTypeEnum::ASC))));
			}
		}

		public function getPromos() {
			return [];
		}
		
		public function addPromo($data) {
			return $data;
		}
	}

?>