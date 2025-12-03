<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'order.php';

	class OrdersBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM orders' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'orderInfo');
		}

		public function add(orderInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO orders ( DayShiftId, AreaId, ClientId, ClientName, Phone, ContactPhone, Address, Latitude, Longitude, CourierId, CourierName, CourierPhone, Price, PriceFull, Products, DiscountId, PriceDiscount, Discount, DiscountPercent, ManualDiscount, ManualDiscountPercent, PromoCode, PromoCodeDiscount, PromoCodeDiscountPercent, IsDiscountStatus, ClientBalanceId, UseBalance, DeliveryCost, DeliveryIsFree, DeliveryCostManual, IsPickup, Surrender, Cutlery, PaymentType, TransactionPaymentType, TransactionPaymentSource, IsQuickPay, IsPaid, IsTerminal, IsQR, Comment, CommentAddress, CommentSystem, Rating, Feedback, Date, Type, Target, IsPrinted, DelayMode, IsDelay, IsRobotOrder, Status, UserId, UserName, Platform, Version, DateFinish, DateCreate ) VALUES ( ' . parent::value(isset($data->dayShiftId) ? $data->dayShiftId : NULL) . ', ' . parent::value(isset($data->areaId) ? $data->areaId : NULL) . ', ' . parent::value(isset($data->clientId) ? $data->clientId : NULL) . ', ' . parent::quote(isset($data->clientName) ? $data->clientName : NULL) . ', ' . parent::quote(isset($data->phone) ? $data->phone : NULL) . ', ' . parent::quote(isset($data->contactPhone) ? $data->contactPhone : NULL) . ', ' . parent::quote(isset($data->address) ? $data->address : NULL) . ', ' . parent::value(isset($data->latitude) ? $data->latitude : NULL) . ', ' . parent::value(isset($data->longitude) ? $data->longitude : NULL) . ', ' . parent::value(isset($data->courierId) ? $data->courierId : NULL) . ', ' . parent::quote(isset($data->courierName) ? $data->courierName : NULL) . ', ' . parent::quote(isset($data->courierPhone) ? $data->courierPhone : NULL) . ', ' . parent::value(isset($data->price) ? $data->price : NULL) . ', ' . parent::value(isset($data->priceFull) ? $data->priceFull : NULL) . ', ' . parent::quote(isset($data->products) ? $data->products : NULL) . ', ' . parent::value(isset($data->discountId) ? $data->discountId : NULL) . ', ' . parent::value(isset($data->priceDiscount) ? $data->priceDiscount : NULL) . ', ' . parent::value(isset($data->discount) ? $data->discount : NULL) . ', ' . parent::value(isset($data->discountPercent) ? $data->discountPercent : NULL) . ', ' . parent::value(isset($data->manualDiscount) ? $data->manualDiscount : NULL) . ', ' . parent::value(isset($data->manualDiscountPercent) ? $data->manualDiscountPercent : NULL) . ', ' . parent::quote(isset($data->promoCode) ? $data->promoCode : NULL) . ', ' . parent::value(isset($data->promoCodeDiscount) ? $data->promoCodeDiscount : NULL) . ', ' . parent::value(isset($data->promoCodeDiscountPercent) ? $data->promoCodeDiscountPercent : NULL) . ', ' . parent::value(isset($data->isDiscountStatus) ? $data->isDiscountStatus : NULL) . ', ' . parent::value(isset($data->clientBalanceId) ? $data->clientBalanceId : NULL) . ', ' . parent::value(isset($data->useBalance) ? $data->useBalance : NULL) . ', ' . parent::value(isset($data->deliveryCost) ? $data->deliveryCost : NULL) . ', ' . parent::value(isset($data->deliveryIsFree) ? $data->deliveryIsFree : NULL) . ', ' . parent::value(isset($data->deliveryCostManual) ? $data->deliveryCostManual : NULL) . ', ' . parent::value(isset($data->isPickup) ? $data->isPickup : NULL) . ', ' . parent::value(isset($data->surrender) ? $data->surrender : NULL) . ', ' . parent::value(isset($data->cutlery) ? $data->cutlery : NULL) . ', ' . parent::value(isset($data->paymentType) ? $data->paymentType : NULL) . ', ' . parent::value(isset($data->transactionPaymentType) ? $data->transactionPaymentType : NULL) . ', ' . parent::value(isset($data->transactionPaymentSource) ? $data->transactionPaymentSource : NULL) . ', ' . parent::value(isset($data->isQuickPay) ? $data->isQuickPay : NULL) . ', ' . parent::value(isset($data->isPaid) ? $data->isPaid : NULL) . ', ' . parent::value(isset($data->isTerminal) ? $data->isTerminal : NULL) . ', ' . parent::value(isset($data->isQR) ? $data->isQR : NULL) . ', ' . parent::quote(isset($data->comment) ? $data->comment : NULL) . ', ' . parent::quote(isset($data->commentAddress) ? $data->commentAddress : NULL) . ', ' . parent::quote(isset($data->commentSystem) ? $data->commentSystem : NULL) . ', ' . parent::value(isset($data->rating) ? $data->rating : NULL) . ', ' . parent::quote(isset($data->feedback) ? $data->feedback : NULL) . ', ' . parent::value(isset($data->date) ? $data->date : NULL) . ', ' . parent::value(isset($data->type) ? $data->type : NULL) . ', ' . parent::value(isset($data->target) ? $data->target : NULL) . ', ' . parent::value(isset($data->isPrinted) ? $data->isPrinted : NULL) . ', ' . parent::value(isset($data->delayMode) ? $data->delayMode : NULL) . ', ' . parent::value(isset($data->isDelay) ? $data->isDelay : NULL) . ', ' . parent::value(isset($data->isRobotOrder) ? $data->isRobotOrder : NULL) . ', ' . parent::value(isset($data->status) ? $data->status : NULL) . ', ' . parent::quote(isset($data->userId) ? $data->userId : NULL) . ', ' . parent::quote(isset($data->userName) ? $data->userName : NULL) . ', ' . parent::quote(isset($data->platform) ? $data->platform : NULL) . ', ' . parent::quote(isset($data->version) ? $data->version : NULL) . ', ' . parent::value(isset($data->dateFinish) ? $data->dateFinish : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(orderInfo $data, $conditions) {
			$this->conn->prepare('UPDATE orders SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM orders' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/orders.php';

?>