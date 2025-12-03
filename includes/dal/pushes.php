<?php

	require_once __DAL			. 'base.php';

	require_once __ENTITIES		. 'push.php';

	require_once __ENUMS		. 'pushtarget.php';

	class Pushes extends Base {

		private $url				= __PUSH_API_URL;
		private $courier_app_id		= __COURIER_PUSH_APP_ID;
		private $courier_secret_key	= __COURIER_PUSH_SECRETKEY;
		private $client_app_id		= __CLIENT_PUSH_APP_ID;
		private $client_secret_key	= __CLIENT_PUSH_SECRETKEY;
		private $manager_app_id		= __MANAGER_PUSH_APP_ID;
		private $manager_secret_key	= __MANAGER_PUSH_SECRETKEY;

		public function add(pushInfo $data) {
			$response = $this->sendMessage($data->title, $data->subtitle, $data->text, $data->tag, $data->value, $data->data, $data->target);
			return $response;
		}

		public function cook($clientId) {
			$info = pushInfo::create('Заказ принят', '', 'Ваш заказ начали готовить! Мы сообщим вам когда он будет готов и передан курьеру.', 'client_id', $clientId, null, PushTargetEnum::CLIENT);
			$response = $this->add($info);
			return $response;
		}

		public function delay($clientId, $discount, $dateTill) {
			$info = pushInfo::create('Простите, что подвели', '', sprintf('С нас скидкаи %s%% — промокод уже у вас в профиле и сработает до %s', $discount, helper::dateGet($dateTill)), 'client_id', $clientId, null, PushTargetEnum::CLIENT);
			$response = $this->add($info);
			return $response;
		}

		// private
		private function sendMessage($title, $subtitle, $text, $tag, $value, $data, $target) {
			$content = array('en' => $text);
			$headings = array('en' => $title);
			$subtitle = array('en' => $subtitle);
			$keys = $this->keysGet($target);
			$fields = array(
				'app_id' => $keys['app_id'],
				//'included_segments' => ['All'],
				'filters' => array(array('field' => 'tag', 'key' => $tag, 'value' => $value)),
				'data' => $data,
				'contents' => $content,
				'headings' => $headings,
				'subtitle' => $subtitle,
				'ios_badgeType' => 'Increase',
				'ios_badgeCount' => 1
			);
			$fields = json_encode($fields);

			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL, $this->url);
			curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json; charset=utf-8', 'Authorization: Basic ' . $keys['secret_key']));
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_HEADER, false);
			curl_setopt($ch, CURLOPT_POST, true);
			curl_setopt($ch, CURLOPT_POSTFIELDS, $fields);
			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

			$response = curl_exec($ch);
			curl_close($ch);

			return $response;
		}

		private function keysGet($target) {
			switch ($target) {
				default:
				case PushTargetEnum::CLIENT:
					return array('app_id' => $this->client_app_id, 'secret_key' => $this->client_secret_key);
				case PushTargetEnum::COURIER:
					return array('app_id' => $this->courier_app_id, 'secret_key' => $this->courier_secret_key);
				case PushTargetEnum::MANAGER:
					return array('app_id' => $this->manager_app_id, 'secret_key' => $this->manager_secret_key);
			}
		}

	}

?>