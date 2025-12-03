<?php

	require_once __DAL			. 'base.php';

	require_once __ENUMS		. 'ordertargettype.php';

	class Tg extends Base {

		private $url		= __TG_BOT_URL;
		private $chat_id	= __TG_CHAT_ID;

		public function send($order, $ispaid) {
			$rn = "\r\n";
			$message = '*Заказ #' . $order->id . '*' . $rn;
			$message .= 'через ' . OrderTargetTypeEnum::get($order->target) . $rn;
			$message .= 'Оплата: *' . ($ispaid ? 'Оплачено' : 'Курьеру') . ' *' . $rn;
			if ($order->isTerminal === 1) $message .= 'Нужен терминал: *Да*' . $rn;
			if ($order->surrender) $message .= 'Сдача с: *' . $order->surrender . ' ₽*' . $rn;
			$message .= 'Сумма заказа: *' . $order->price .' ₽*' . $rn;
			if ($order->isPickup === 1)
				$message .= '*Самовывоз*' . $rn;
			else $message .= 'Стоимость доставки: *' . ($order->deliveryIsFree ? '0 ₽ (бесплатно)*' : $order->deliveryCost . ' ₽*') . $rn;
			$message .= 'Сумма к оплате: *' . $order->priceFull .' ₽*' . $rn;
			if ($order->promoCode) $message .= 'Промокод: *' . strtoupper($order->promoCode). ' (' . $order->promoCodeDiscount . '  ₽) *' . $rn;
			$message .= 'Телефон: +' . $order->phone . $rn;
			if ($order->clientName) $message .= 'Клиент: ' . $order->clientName . $rn;
			$message .= 'Адрес: *' . helper::markdownEscapeAsterix($this->addressFix($order->address)) . '*' . $rn;
			if ($order->areaId) $message .= 'Назначено на: *' . $this->areaGet($order->areaId) . '*' . $rn;
            $productsString = str_replace(
                '<br>',
                $rn,
                $order->products);
            $message .= $productsString;
//			$message .= $order->products;
			$message = helper::markdownEscape($message, false);
			return $this->add($message);
		}

		public function customSend(string $message) {
			return $this->add(helper::markdownEscape($message));
		}

		// private funcs
		private function add($text) {
			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL, $this->url . '/sendMessage');
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
			curl_setopt($ch, CURLOPT_POST, TRUE);
			curl_setopt($ch, CURLOPT_POSTFIELDS, ['chat_id' => $this->chat_id, 'text' => $text, 'parse_mode' => 'MarkdownV2']);
			$response = curl_exec($ch);
			curl_close($ch);
			return $response;
		}
		private function addressFix($address) {
			$address = str_replace('ул. ул. ', 'ул. ', $address);
			$address = str_replace('ул. улица', 'ул. ', $address);
			return $address;
		}
		private function areaGet($areaId) {
			return $areaId === 1 ? 'Александра Невского' : 'Московское ш.';
		}

	}

?>