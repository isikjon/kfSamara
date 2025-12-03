<?php

	require_once __ENGINE		. 'clientpromocodes.php';
	require_once __ENGINE		. 'fortunewheelprices.php';
	require_once __ENGINE		. 'fortunewheelprizes.php';
	require_once __ENGINE		. 'settings.php';

	require_once __ENUMS		. 'clientpromocodetarget.php';
	require_once __ENUMS		. 'commonstatus.php';
	require_once __ENUMS		. 'promocodetype.php';

	class FortunewheelclientsController extends FortunewheelclientsBaseController {

		public function byIdGet($id) {
			$res = $this->controller->byIdGet($id);
			Logs::add(null);
			return $res;
		}

		public function prizeGet($clientId) {
			$fortunewheelprizes = new FortunewheelprizesController($this->conn, 'fortunewheelprizes');
			$prizes = $fortunewheelprizes->get();
			$settings = new SettingsController($this->conn, 'settings');
			$s = $settings->get(array('conditions' => array(array('k' => 'code', 'v' => 'wheel-of-fortune-win'))));
			$chance = (int)$s[0]->value;
			$win = array();
			$lose = array();
			for ($i = 0, $j = sizeof($prizes); $i < $j; $i++) {
				if ($prizes[$i]->isEmpty === 1) array_push($lose, $prizes[$i]);
				else array_push($win, $prizes[$i]);
			}
			$winChance = rand(0, 100);
			$arr = $chance > $winChance ? $win : $lose;
			$id = rand(0, sizeof($arr) - 1);
			$prize = $arr[$id];
			Logs::add(sprintf('FortuneWheel prizeGet. ClientId: %s, PrizeId: %s', $clientId, $prize->id), 'fortunewheelclients');
			return $prize;
		}

		public function priceGet($clientId) {
			$fortunewheelprices = new FortunewheelpricesController($this->conn, 'fortunewheelprices');
			$prices = $fortunewheelprices->get();
			$attempts = $this->controller->attemptsGet($clientId);
			if ($attempts) {
				$i = sizeof($attempts);
				if ($i > 10) $i = 10;
				$attempts = array('attempts' => $attempts, 'price' => $prices[$i-1]->price, 'id' => $prices[$i-1]->id);
				return $attempts;
			}
			return null;
		}

		public function prizeSet($data) {
			$settings = new SettingsController($this->conn, 'settings');
			$s = $settings->get(array('conditions' => array(array('k' => 'code', 'v' => 'wheel-of-fortune-win-days'))));
			$dateTill =  time() + (60 * 60 * 24 * (int)$s[0]->value);
			$info = new fortunewheelclientInfo();
			$info->clientId = $data['clientId'];
			$info->clientName = $data['clientName'];
			$info->phone = $data['phone'];
			$info->status = $data['status'];
			$info->dateTill = $dateTill;
			if (isset($data['discount'])) {
				$info->discount = $data['discount'];
				$info->discountCode = strtoupper(helper::generateCode());
			}
			if (isset($data['productId'])) {
				$info->productId = $data['productId'];
				$info->productName = $data['productName'];
			}
			if (isset($data['offline'])) $info->offline = $data['offline'];
			if (isset($data['freeDelivery'])) $info->freeDelivery = $data['freeDelivery'];
			if (isset($data['price'])) $info->price = $data['price'];
			if (isset($data['discount'])) {
				$clientpromocodes = new ClientpromocodesController($this->conn, 'clientpromocodes');
				$promoInfo = clientpromocodInfo::create(0, $info->clientId, null, $info->discountCode, $info->discount, PromoCodeTypeEnum::PERCENT, CommonStatusEnum::ACTIVE, 1, ClientPromoCodeTargetEnum::FORTUNE_WHEEL, 'Скидка за выйгрыш в колесе фортуны', $dateTill);
				$clientpromocodes->add(baseInfo::create($promoInfo));
			}
			$id = isset($data['id']) ? $data['id'] : 0;
			if ($id === 0) parent::add(baseInfo::create($info));
			else parent::update(baseInfo::create($info, array(baseConditionInfo::create('id', $id))));
			Logs::add(array('FortuneWheel prizeSet', $data), 'fortunewheelclients');
			return null;
		}

		public function bonusesGet($clientId) {
			$res = $this->controller->bonusesGet($clientId);
			if ($res) {
				$bonuses = array();
				for ($i = 0, $j = sizeof($res); $i < $j; $i++) {
					if ($res[$i]->discount > 0) continue;
					if ($res[$i]->offline > 0) continue;
					array_push($bonuses, $res[$i]);
				}
				return $bonuses;
			}
			return null;
		}

		public function bonusesAllGet($clientId) {
			return $this->controller->bonusesGet($clientId);
		}

	}

?>