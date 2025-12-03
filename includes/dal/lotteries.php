<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'lottery.php';

	class LotteriesBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM lotteries' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'lotteryInfo');
		}

		public function add(lotteryInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO lotteries ( UserId, Name, Description, Price, Discount, PromoCode, RankType, TopUp, Offline, Status, DateTill, DateCreate ) VALUES ( ' . parent::value(isset($data->userId) ? $data->userId : NULL) . ', ' . parent::quote(isset($data->name) ? $data->name : NULL) . ', ' . parent::quote(isset($data->description) ? $data->description : NULL) . ', ' . parent::value(isset($data->price) ? $data->price : NULL) . ', ' . parent::value(isset($data->discount) ? $data->discount : NULL) . ', ' . parent::value(isset($data->promoCode) ? $data->promoCode : NULL) . ', ' . parent::value(isset($data->rankType) ? $data->rankType : NULL) . ', ' . parent::value(isset($data->topUp) ? $data->topUp : NULL) . ', ' . parent::quote(isset($data->offline) ? $data->offline : NULL) . ', ' . parent::value(isset($data->status) ? $data->status : NULL) . ', ' . parent::value(isset($data->dateTill) ? $data->dateTill : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(lotteryInfo $data, $conditions) {
			$this->conn->prepare('UPDATE lotteries SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM lotteries' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/lotteries.php';

?>