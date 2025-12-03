<?php

	require_once __DAL			. 'base.php';

	require_once __ENTITIES		. 'saybot.php';

	class Saybot extends Base {

		private $url		= __SAYBOT_URL;
		private $token		= __SAYBOT_TOKEN;

		public function send($order, $products, $isdelay, $text, $textdelay, $textpickup, $textpickupdelay, $isstandart) {
			$delivery = $isdelay ? ($order->isPickup ? $textpickupdelay : $textdelay) : ($order->isPickup ? $textpickup : $text);
			$data = saybotInfo::create(
				sprintf('%s', $order->id),
				$order->phone,
				$order->clientName ? sprintf('%s', $order->clientName) : 'null',
				$products,
				$order->priceFull . ' руб',
				$this->addressFix($order->address),
				$delivery,
				$order->isPaid ? 'true' : 'false',
				$order->isPickup ? 'true' : 'false',
				$order->date ? $this->dateGet($order->date) : 'null',
				$isstandart ? '1' : '2'
			);
			$data = sprintf('[%s]', json_encode($data));
			Logs::add($data, 'saybot.send');
			return $this->add($data);
		}

		// functions

		private function add($data) {
			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL, $this->url . $this->token);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
			curl_setopt($ch, CURLOPT_POST, TRUE);
			curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
			$response = curl_exec($ch);
			curl_close($ch);
			return $response;
		}
		private function addressFix($address) {
			if (strpos('улица', $address) === false) {
				$address = str_replace('ул. ул.', 'улица', $address);
				$address = str_replace('ул. ул', 'улица', $address);
				$address = str_replace('ул. улица', 'улица', $address);
				$address = str_replace('улица улица', 'улица', $address);
			} else {
				$address = str_replace('ул. ул.', '', $address);
				$address = str_replace('ул.', '', $address);
				$address = trim($address);
			}
			$address = str_replace('кв.', 'квартира', $address);
			return $address;
		}
		private function dateGet($date) {
			$dt = new DateTime();
			$dt->setTimestamp($date);
			$intlFormatter = new IntlDateFormatter('ru_RU', IntlDateFormatter::SHORT, IntlDateFormatter::SHORT);
			$intlFormatter->setPattern('d MMMM в H:mm');
			return $intlFormatter->format($dt);
		}

	}

?>