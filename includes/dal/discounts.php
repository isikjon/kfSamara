<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'discount.php';

	class DiscountsBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM discounts' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'discountInfo');
		}

		public function add(discountInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO discounts ( UserId, Name, Discount, DiscountPercent, ConditionAmount, ConditionTimeStart, ConditionTimeEnd, DateTill, DateCreate ) VALUES ( ' . parent::value(isset($data->userId) ? $data->userId : NULL) . ', ' . parent::quote(isset($data->name) ? $data->name : NULL) . ', ' . parent::value(isset($data->discount) ? $data->discount : NULL) . ', ' . parent::value(isset($data->discountPercent) ? $data->discountPercent : NULL) . ', ' . parent::value(isset($data->conditionAmount) ? $data->conditionAmount : NULL) . ', ' . parent::quote(isset($data->conditionTimeStart) ? $data->conditionTimeStart : NULL) . ', ' . parent::quote(isset($data->conditionTimeEnd) ? $data->conditionTimeEnd : NULL) . ', ' . parent::value(isset($data->dateTill) ? $data->dateTill : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(discountInfo $data, $conditions) {
			$this->conn->prepare('UPDATE discounts SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM discounts' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/discounts.php';

?>