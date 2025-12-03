<?php

	class orderInfo {

		public $id, $dayShiftId, $areaId, $clientId, $clientName, $phone, $contactPhone, $address, $latitude, $longitude, $courierId, $courierName, $courierPhone, $price, $priceFull, $products, $discountId, $priceDiscount, $discount, $discountPercent, $manualDiscount, $manualDiscountPercent, $promoCode, $promoCodeDiscount, $promoCodeDiscountPercent, $isDiscountStatus, $clientBalanceId, $useBalance, $deliveryCost, $deliveryIsFree, $deliveryCostManual, $isPickup, $surrender, $cutlery, $paymentType, $transactionPaymentType, $transactionPaymentSource, $isQuickPay, $isPaid, $isTerminal, $isQR, $comment, $commentAddress, $commentSystem, $rating, $feedback, $date, $type, $target, $isPrinted, $delayMode, $isDelay, $isRobotOrder, $status, $userId, $userName, $platform, $version, $dateFinish, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->dayShiftId = isset($data['dayShiftId']) ? (int)$data['dayShiftId'] : 0;
					$this->areaId = isset($data['areaId']) ? (int)$data['areaId'] : 0;
					$this->clientId = isset($data['clientId']) ? (int)$data['clientId'] : 0;
					$this->clientName = isset($data['clientName']) ? $data['clientName'] : null;
					$this->phone = isset($data['phone']) ? $data['phone'] : null;
					$this->contactPhone = isset($data['contactPhone']) ? $data['contactPhone'] : null;
					$this->address = isset($data['address']) ? $data['address'] : null;
					$this->latitude = isset($data['latitude']) ? (double)$data['latitude'] : 0;
					$this->longitude = isset($data['longitude']) ? (double)$data['longitude'] : 0;
					$this->courierId = isset($data['courierId']) ? (int)$data['courierId'] : 0;
					$this->courierName = isset($data['courierName']) ? $data['courierName'] : null;
					$this->courierPhone = isset($data['courierPhone']) ? $data['courierPhone'] : null;
					$this->price = isset($data['price']) ? (int)$data['price'] : 0;
					$this->priceFull = isset($data['priceFull']) ? (int)$data['priceFull'] : 0;
					$this->products = isset($data['products']) ? $data['products'] : null;
					$this->discountId = isset($data['discountId']) ? (int)$data['discountId'] : 0;
					$this->priceDiscount = isset($data['priceDiscount']) ? (int)$data['priceDiscount'] : 0;
					$this->discount = isset($data['discount']) ? (int)$data['discount'] : 0;
					$this->discountPercent = isset($data['discountPercent']) ? (int)$data['discountPercent'] : 0;
					$this->manualDiscount = isset($data['manualDiscount']) ? (int)$data['manualDiscount'] : 0;
					$this->manualDiscountPercent = isset($data['manualDiscountPercent']) ? (int)$data['manualDiscountPercent'] : 0;
					$this->promoCode = isset($data['promoCode']) ? $data['promoCode'] : null;
					$this->promoCodeDiscount = isset($data['promoCodeDiscount']) ? (int)$data['promoCodeDiscount'] : 0;
					$this->promoCodeDiscountPercent = isset($data['promoCodeDiscountPercent']) ? (int)$data['promoCodeDiscountPercent'] : 0;
					$this->isDiscountStatus = isset($data['isDiscountStatus']) ? (int)$data['isDiscountStatus'] : 0;
					$this->clientBalanceId = isset($data['clientBalanceId']) ? (int)$data['clientBalanceId'] : 0;
					$this->useBalance = isset($data['useBalance']) ? (int)$data['useBalance'] : 0;
					$this->deliveryCost = isset($data['deliveryCost']) ? (int)$data['deliveryCost'] : 0;
					$this->deliveryIsFree = isset($data['deliveryIsFree']) ? (int)$data['deliveryIsFree'] : 0;
					$this->deliveryCostManual = isset($data['deliveryCostManual']) ? (int)$data['deliveryCostManual'] : 0;
					$this->isPickup = isset($data['isPickup']) ? (int)$data['isPickup'] : 0;
					$this->surrender = isset($data['surrender']) ? (int)$data['surrender'] : 0;
					$this->cutlery = isset($data['cutlery']) ? (int)$data['cutlery'] : 0;
					$this->paymentType = isset($data['paymentType']) ? (int)$data['paymentType'] : 0;
					$this->transactionPaymentType = isset($data['transactionPaymentType']) ? (int)$data['transactionPaymentType'] : 0;
					$this->transactionPaymentSource = isset($data['transactionPaymentSource']) ? (int)$data['transactionPaymentSource'] : 0;
					$this->isQuickPay = isset($data['isQuickPay']) ? (int)$data['isQuickPay'] : 0;
					$this->isPaid = isset($data['isPaid']) ? (int)$data['isPaid'] : 0;
					$this->isTerminal = isset($data['isTerminal']) ? (int)$data['isTerminal'] : 0;
					$this->isQR = isset($data['isQR']) ? (int)$data['isQR'] : 0;
					$this->comment = isset($data['comment']) ? $data['comment'] : null;
					$this->commentAddress = isset($data['commentAddress']) ? $data['commentAddress'] : null;
					$this->commentSystem = isset($data['commentSystem']) ? $data['commentSystem'] : null;
					$this->rating = isset($data['rating']) ? (int)$data['rating'] : 0;
					$this->feedback = isset($data['feedback']) ? $data['feedback'] : null;
					$this->date = isset($data['date']) ? (int)$data['date'] : 0;
					$this->type = isset($data['type']) ? (int)$data['type'] : 0;
					$this->target = isset($data['target']) ? (int)$data['target'] : 0;
					$this->isPrinted = isset($data['isPrinted']) ? (int)$data['isPrinted'] : 0;
					$this->delayMode = isset($data['delayMode']) ? (int)$data['delayMode'] : 0;
					$this->isDelay = isset($data['isDelay']) ? (int)$data['isDelay'] : 0;
					$this->isRobotOrder = isset($data['isRobotOrder']) ? (int)$data['isRobotOrder'] : 0;
					$this->status = isset($data['status']) ? (int)$data['status'] : 0;
					$this->userId = isset($data['userId']) ? $data['userId'] : null;
					$this->userName = isset($data['userName']) ? $data['userName'] : null;
					$this->platform = isset($data['platform']) ? $data['platform'] : null;
					$this->version = isset($data['version']) ? $data['version'] : null;
					$this->dateFinish = isset($data['dateFinish']) ? (int)$data['dateFinish'] : 0;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->dayShiftId = (int)$data['DayShiftId'];
					$this->areaId = (int)$data['AreaId'];
					$this->clientId = (int)$data['ClientId'];
					$this->clientName = $data['ClientName'];
					$this->phone = $data['Phone'];
					$this->contactPhone = $data['ContactPhone'];
					$this->address = $data['Address'];
					$this->latitude = (double)$data['Latitude'];
					$this->longitude = (double)$data['Longitude'];
					$this->courierId = (int)$data['CourierId'];
					$this->courierName = $data['CourierName'];
					$this->courierPhone = $data['CourierPhone'];
					$this->price = (int)$data['Price'];
					$this->priceFull = (int)$data['PriceFull'];
					$this->products = $data['Products'];
					$this->discountId = (int)$data['DiscountId'];
					$this->priceDiscount = (int)$data['PriceDiscount'];
					$this->discount = (int)$data['Discount'];
					$this->discountPercent = (int)$data['DiscountPercent'];
					$this->manualDiscount = (int)$data['ManualDiscount'];
					$this->manualDiscountPercent = (int)$data['ManualDiscountPercent'];
					$this->promoCode = $data['PromoCode'];
					$this->promoCodeDiscount = (int)$data['PromoCodeDiscount'];
					$this->promoCodeDiscountPercent = (int)$data['PromoCodeDiscountPercent'];
					$this->isDiscountStatus = (int)$data['IsDiscountStatus'];
					$this->clientBalanceId = (int)$data['ClientBalanceId'];
					$this->useBalance = (int)$data['UseBalance'];
					$this->deliveryCost = (int)$data['DeliveryCost'];
					$this->deliveryIsFree = (int)$data['DeliveryIsFree'];
					$this->deliveryCostManual = (int)$data['DeliveryCostManual'];
					$this->isPickup = (int)$data['IsPickup'];
					$this->surrender = (int)$data['Surrender'];
					$this->cutlery = (int)$data['Cutlery'];
					$this->paymentType = (int)$data['PaymentType'];
					$this->transactionPaymentType = (int)$data['TransactionPaymentType'];
					$this->transactionPaymentSource = (int)$data['TransactionPaymentSource'];
					$this->isQuickPay = (int)$data['IsQuickPay'];
					$this->isPaid = (int)$data['IsPaid'];
					$this->isTerminal = (int)$data['IsTerminal'];
					$this->isQR = (int)$data['IsQR'];
					$this->comment = $data['Comment'];
					$this->commentAddress = $data['CommentAddress'];
					$this->commentSystem = $data['CommentSystem'];
					$this->rating = (int)$data['Rating'];
					$this->feedback = $data['Feedback'];
					$this->date = (int)$data['Date'];
					$this->type = (int)$data['Type'];
					$this->target = (int)$data['Target'];
					$this->isPrinted = (int)$data['IsPrinted'];
					$this->delayMode = (int)$data['DelayMode'];
					$this->isDelay = (int)$data['IsDelay'];
					$this->isRobotOrder = (int)$data['IsRobotOrder'];
					$this->status = (int)$data['Status'];
					$this->userId = $data['UserId'];
					$this->userName = $data['UserName'];
					$this->platform = $data['Platform'];
					$this->version = $data['Version'];
					$this->dateFinish = (int)$data['DateFinish'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $dayShiftId = null, $areaId = null, $clientId = null, $clientName = null, $phone = null, $contactPhone = null, $address = null, $latitude = null, $longitude = null, $courierId = null, $courierName = null, $courierPhone = null, $price = null, $priceFull = null, $products = null, $discountId = null, $priceDiscount = null, $discount = null, $discountPercent = null, $manualDiscount = null, $manualDiscountPercent = null, $promoCode = null, $promoCodeDiscount = null, $promoCodeDiscountPercent = null, $isDiscountStatus = null, $clientBalanceId = null, $useBalance = null, $deliveryCost = null, $deliveryIsFree = null, $deliveryCostManual = null, $isPickup = null, $surrender = null, $cutlery = null, $paymentType = null, $transactionPaymentType = null, $transactionPaymentSource = null, $isQuickPay = null, $isPaid = null, $isTerminal = null, $isQR = null, $comment = null, $commentAddress = null, $commentSystem = null, $rating = null, $feedback = null, $date = null, $type = null, $target = null, $isPrinted = null, $delayMode = null, $isDelay = null, $isRobotOrder = null, $status = null, $userId = null, $userName = null, $platform = null, $version = null, $dateFinish = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->dayShiftId = $dayShiftId;
			$instance->areaId = $areaId;
			$instance->clientId = $clientId;
			$instance->clientName = $clientName;
			$instance->phone = $phone;
			$instance->contactPhone = $contactPhone;
			$instance->address = $address;
			$instance->latitude = $latitude;
			$instance->longitude = $longitude;
			$instance->courierId = $courierId;
			$instance->courierName = $courierName;
			$instance->courierPhone = $courierPhone;
			$instance->price = $price;
			$instance->priceFull = $priceFull;
			$instance->products = $products;
			$instance->discountId = $discountId;
			$instance->priceDiscount = $priceDiscount;
			$instance->discount = $discount;
			$instance->discountPercent = $discountPercent;
			$instance->manualDiscount = $manualDiscount;
			$instance->manualDiscountPercent = $manualDiscountPercent;
			$instance->promoCode = $promoCode;
			$instance->promoCodeDiscount = $promoCodeDiscount;
			$instance->promoCodeDiscountPercent = $promoCodeDiscountPercent;
			$instance->isDiscountStatus = $isDiscountStatus;
			$instance->clientBalanceId = $clientBalanceId;
			$instance->useBalance = $useBalance;
			$instance->deliveryCost = $deliveryCost;
			$instance->deliveryIsFree = $deliveryIsFree;
			$instance->deliveryCostManual = $deliveryCostManual;
			$instance->isPickup = $isPickup;
			$instance->surrender = $surrender;
			$instance->cutlery = $cutlery;
			$instance->paymentType = $paymentType;
			$instance->transactionPaymentType = $transactionPaymentType;
			$instance->transactionPaymentSource = $transactionPaymentSource;
			$instance->isQuickPay = $isQuickPay;
			$instance->isPaid = $isPaid;
			$instance->isTerminal = $isTerminal;
			$instance->isQR = $isQR;
			$instance->comment = $comment;
			$instance->commentAddress = $commentAddress;
			$instance->commentSystem = $commentSystem;
			$instance->rating = $rating;
			$instance->feedback = $feedback;
			$instance->date = $date;
			$instance->type = $type;
			$instance->target = $target;
			$instance->isPrinted = $isPrinted;
			$instance->delayMode = $delayMode;
			$instance->isDelay = $isDelay;
			$instance->isRobotOrder = $isRobotOrder;
			$instance->status = $status;
			$instance->userId = $userId;
			$instance->userName = $userName;
			$instance->platform = $platform;
			$instance->version = $version;
			$instance->dateFinish = $dateFinish;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>