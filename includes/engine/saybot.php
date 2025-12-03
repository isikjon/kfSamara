<?php

	require_once __DAL		. 'saybot.php';

	class SaybotController {

		private $obj;

		public function __construct() {
			$this->obj = new Saybot(null);
		}

		public function send($order, $products, $settings) {
			$setInfo = $settings->byCodeAreaGet(array('code' => 'delivery-delay', 'areaId' => $order->areaId));
			$isdelay = $setInfo->value === '1';
			$setInfo = $settings->byCodeGet('robot-delivery-text');
			$text = $setInfo->value;
			$setInfo = $settings->byCodeGet('robot-delivery-text-delay');
			$textdelay = $setInfo->value;
			$setInfo = $settings->byCodeGet('robot-pickup-text');
			$textpickup = $setInfo->value;
			$setInfo = $settings->byCodeGet('robot-pickup-text-delay');
			$textpickupdelay = $setInfo->value;
			$setInfo = $settings->byCodeGet('robot-answer-type');
			$isstandart = $setInfo->value === '0';
			$res = $this->obj->send($order, $products, $isdelay, $text, $textdelay, $textpickup, $textpickupdelay, $isstandart);
			Logs::add(array($res, $order));
			return $res;
		}

	}

?>