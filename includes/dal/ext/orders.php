<?php

	require_once __ENTITIES		. 'ordercompetition.php';
	require_once __ENTITIES		. 'orderitemcount.php';

	require_once __ENUMS		. 'orderpaymenttype.php';
	require_once __ENUMS		. 'orderstatus.php';
	require_once __ENUMS		. 'transactionstatus.php';

	class Orders extends OrdersBase {

		private $statuses = array(
			OrderStatusEnum::OPERATOR_WAIT,
			OrderStatusEnum::COOK_WAIT,
			OrderStatusEnum::COOK_ACCEPTED,
			OrderStatusEnum::COOK_DONE,
			OrderStatusEnum::COLLECTOR_WAIT,
			OrderStatusEnum::COLLECTOR_ACCEPTED,
			OrderStatusEnum::COLLECTOR_DONE,
			OrderStatusEnum::LOGIST_WAIT,
			OrderStatusEnum::LOGIST_ACCEPTED,
			OrderStatusEnum::LOGIST_DONE,
			OrderStatusEnum::COURIER_WAIT,
			OrderStatusEnum::COURIER_ACCEPTED,
			OrderStatusEnum::COURIER_IN_ROUTE,
			OrderStatusEnum::COURIER_DONE,
			OrderStatusEnum::FINISH,
			OrderStatusEnum::ARCHIVE
		);

		public function byIdGet($id) {
			$stmt = $this->conn->prepare('SELECT * FROM orders WHERE Id = ' . $id);
			$stmt->execute();
			return parent::set($stmt, false, 'orderInfo');
		}

		public function delayGet($dayShiftId) {
			$statuses = array(
				OrderStatusEnum::COURIER_DONE,
				OrderStatusEnum::FINISH
			);
			$stmt = $this->conn->prepare(sprintf('SELECT * FROM orders WHERE DayShiftId = %s AND Status IN (%s) AND (IsDelay = 0 OR IsDelay IS NULL)', $dayShiftId, implode(',', $statuses)));
			$stmt->execute();
			return parent::set($stmt, true, 'orderInfo');
		}

		public function finishByDayShift($dayShiftId) {
			$statuses = array(
				OrderStatusEnum::FINISH,
				OrderStatusEnum::ARCHIVE
			);
			$stmt = $this->conn->prepare(sprintf('SELECT * FROM orders WHERE DayShiftId = %s AND Status IN (%s)', $dayShiftId, implode(',', $statuses)));
			$stmt->execute();
			return parent::set($stmt, true, 'orderInfo');
		}

		public function dispatcherActiveGet() {
			$stmt = $this->conn->prepare(sprintf('SELECT * FROM orders WHERE (Status = %s AND paymentType = %s) OR (Status = %s)', OrderStatusEnum::USER_ADDED, OrderPaymentTypeEnum::CASH, OrderStatusEnum::USER_PAID));
			$stmt->execute();
			return parent::set($stmt, true, 'orderInfo');
		}

		public function find($search, $dateStart, $dateEnd, $status, $areaId, $dayShiftIds, $date, $clientPhone) {
			$search_query = ''; $search_datestart = ''; $search_dateend = ''; $search_status = ''; $search_areaid = ''; $search_dayshifts = ''; $search_date = ''; $search_phone = '';
			$search = trim($search);
			if (!empty($clientPhone)) $search_phone = sprintf('AND Phone = %s', $clientPhone);
			if (!empty($search)) $search_query = sprintf('AND (Phone LIKE "%%%s%%" OR ClientName LIKE "%%%s%%" OR Address LIKE "%%%s%%" OR Id LIKE "%%%s%%" OR CommentSystem LIKE "%%%s%%")', $search, $search, $search, $search, $search);
			if (!empty($dateStart)) $search_datestart = sprintf('AND DateCreate >= %s', $dateStart);
			if (!empty($dateEnd)) $search_dateend = sprintf('AND DateCreate <= %s', $dateEnd);
			if (!empty($status)) $search_status = sprintf('AND Status = %s', $status);
			if (!empty($areaId)) $search_areaid = sprintf('AND AreaId = %s', $areaId);
			if (!empty($dayShiftIds) && sizeof($dayShiftIds) > 0) $search_dayshifts = sprintf('AND DayShiftId IN (%s)', implode(',', $dayShiftIds));
			if (!empty($date)) $search_date = sprintf('AND Date > %s', $date);
			$stmt = $this->conn->prepare(sprintf('SELECT * FROM orders WHERE Status <> %s %s %s %s %s %s %s %s %s', OrderStatusEnum::HOLD, $search_query, $search_datestart, $search_dateend, $search_status, $search_areaid, $search_dayshifts, $search_date, $search_phone));
			$stmt->execute();
			return parent::set($stmt, true, 'orderInfo');
		}

		// reports

		public function reportOnline($areaId, $dayShiftId) {
			$query = sprintf('SELECT SUM(A.Amount), COUNT(A.Id)
							FROM transactions A
							LEFT JOIN orders B ON A.OrderId = B.Id
							LEFT JOIN orders C ON C.CommentSystem = B.Id
							WHERE A.Status = %s AND ((C.AreaId = %s AND C.DayShiftId = %s) OR (B.AreaId = %s AND B.DayShiftId = %s)) AND (C.Date IS NULL OR C.Date < UNIX_TIMESTAMP())', TransactionStatusEnum::FINISH, $areaId, $dayShiftId, $areaId, $dayShiftId);
			$stmt = $this->conn->prepare($query);
			$stmt->execute();
			$row = $stmt->fetch(PDO::FETCH_ASSOC);
			$res = array_values($row);
			return array('amount' => (float)$res[0], 'count' => (int)$res[1]);
		}

		public function deferredGet($start, $end) {
			if (is_null($start) || is_null($end)) list($start, $end) = helper::dayStartEndGet();
			$stmt = $this->conn->prepare(sprintf('SELECT * FROM orders WHERE Date > %s AND Date < %s AND Status IN (%s) AND DateCreate < %s', $start, $end, implode(',', $this->statuses), $start));
			$stmt->execute();
			return parent::set($stmt, true, 'orderInfo');
		}

		// statistics

		public function statisticGet($start, $end) {
			$stmt = $this->conn->prepare(sprintf('SELECT * FROM orders WHERE Status IN (%s) AND DateCreate >= %s AND DateCreate <= %s', implode(',', $this->statuses), $start, $end));
			$stmt->execute();
			return parent::set($stmt, true, 'orderInfo');
		}

		public function byDatesAndStatusGet($start, $end, $statuses) {
			$stmt = $this->conn->prepare(sprintf('SELECT * FROM orders WHERE Status IN (%s) AND DateCreate >= %s AND DateCreate <= %s', implode(',', $statuses), $start, $end));
			$stmt->execute();
			return parent::set($stmt, true, 'orderInfo');
		}

		public function byDatesAndStatusClientGet($start, $end, $statuses, $clientId) {
			$stmt = $this->conn->prepare(sprintf('SELECT * FROM orders WHERE Status IN (%s) AND ClientId = %s AND DateCreate >= %s AND DateCreate <= %s', implode(',', $statuses), $clientId, $start, $end));
			$stmt->execute();
			return parent::set($stmt, true, 'orderInfo');
		}

		public function popularProductsGet($start) {
			$date = sprintf('AND B.DateCreate > %s', $start);
			$query = sprintf('SELECT SUM(X.Quantity * X.Count) AS Count, X.ProductName, X.SectionId, X.SectionName, X.Price, X.PriceDiscount, X.ProductId
							FROM (
								SELECT COUNT(A.ProductId) AS Count, A.ProductName, A.Quantity, A.SectionId, A.SectionName, A.Price, A.PriceDiscount, A.ProductId FROM orderitems A
								INNER JOIN orders B ON B.Id = A.OrderId
								WHERE B.AreaId IS NOT NULL AND B.DayShiftId IS NOT NULL AND B.Status IN (%s) %s
								GROUP BY A.ProductId, A.ProductName, A.Quantity, A.SectionId, A.SectionName, A.Price, A.PriceDiscount
							) X
							GROUP BY X.ProductName, X.SectionId, X.SectionName, X.Price, X.PriceDiscount, X.ProductId
							ORDER BY Count DESC, ProductName
							LIMIT 50', implode(',', $this->statuses), $date);
			$stmt = $this->conn->prepare($query);
			$stmt->execute();
			return $this->set($stmt, true, 'orderItemCountInfo');
		}

		public function popularProductsAllGet($areaId, $dayShiftId) {
			$query = sprintf('SELECT SUM(X.Quantity * X.Count) AS Count, X.ProductName, X.SectionId, X.SectionName, X.Price, X.PriceDiscount, X.ProductId
							FROM (
								SELECT COUNT(A.ProductId) AS Count, A.ProductName, A.Quantity, A.SectionId, A.SectionName, A.Price, A.PriceDiscount, A.ProductId FROM orderitems A
								INNER JOIN orders B ON B.Id = A.OrderId
								WHERE B.AreaId = %s AND B.DayShiftId = %s AND B.Date IS NULL AND B.Status IN (%s)
								GROUP BY A.ProductId, A.ProductName, A.Quantity, A.SectionId, A.SectionName, A.Price, A.PriceDiscount
							) X
							GROUP BY X.ProductName, X.SectionId, X.SectionName, X.Price, X.PriceDiscount, X.ProductId
							ORDER BY Count DESC, ProductName', $areaId, $dayShiftId, implode(',', $this->statuses));
			// old
			// WHERE B.AreaId = %s AND B.DayShiftId = %s AND B.Status IN (%s)
			$stmt = $this->conn->prepare($query);
			$stmt->execute();
			return $this->set($stmt, true, 'orderItemCountInfo');
		}

		public function popularProductsOldGet($areaId, $start, $end) {
			if (is_null($start) || is_null($end)) list($start, $end) = helper::dayStartEndGet();
			$query = sprintf('SELECT SUM(X.Quantity * X.Count) AS Count, X.ProductName, X.ProductName, X.SectionId, X.SectionName, X.Price, X.PriceDiscount, X.ProductId
							FROM (
								SELECT COUNT(A.ProductId) AS Count, A.ProductName, A.Quantity, A.SectionId, A.SectionName, A.Price, A.PriceDiscount, A.ProductId FROM orderitems A
								INNER JOIN orders B ON B.Id = A.OrderId
								WHERE B.AreaId = %s AND B.Date > %s AND B.Date < %s AND B.Status IN (%s)
								GROUP BY A.ProductId, A.ProductName, A.Quantity, A.SectionId, A.SectionName, A.Price, A.PriceDiscount
							) X
							GROUP BY X.ProductName, X.SectionId, X.SectionName, X.Price, X.PriceDiscount, X.ProductId
							ORDER BY Count DESC, ProductName', $areaId, $start, $end, implode(',', $this->statuses));
			// old
			// WHERE B.AreaId = %s AND B.Date > %s AND B.Date < %s AND B.Status IN (%s) AND B.DateCreate < %s
			$stmt = $this->conn->prepare($query);
			$stmt->execute();
			return $this->set($stmt, true, 'orderItemCountInfo');
		}

		// competitions

		public function leadersCountGet() {
			$now = date(time());
			$firstDay = strtotime(date('Y-m-01', $now));
			$lastDay = strtotime(date('Y-m-t', $now));
			$statuses = implode(',', $this->statuses);
			$query = sprintf('SELECT ClientId, ClientName, Phone, COUNT(*) AS Count FROM orders
								WHERE Status IN (%s)
								AND ClientId > 0
								AND DateCreate > %s AND DateCreate < %s
								GROUP BY ClientId, ClientName, Phone ORDER BY Count DESC', $statuses, $firstDay, $lastDay);
			$stmt = $this->conn->prepare($query);
			$stmt->execute();
			return parent::set($stmt, true, 'orderCompetitionInfo');
		}

		public function leadersAmountGet() {
			$now = date(time());
			$firstDay = strtotime(date('Y-m-01', $now));
			$lastDay = strtotime(date('Y-m-t', $now));
			$statuses = implode(',', $this->statuses);
			$query = sprintf('SELECT ClientId, ClientName, Phone, MAX(Price) AS Price FROM orders
								WHERE Status IN (%s)
								AND Price > 0
								AND ClientId > 0
								AND DateCreate > %s AND DateCreate < %s
								GROUP BY ClientId, ClientName, Phone ORDER BY Price DESC', $statuses, $firstDay, $lastDay);
			$stmt = $this->conn->prepare($query);
			$stmt->execute();
			return parent::set($stmt, true, 'orderCompetitionInfo');
		}

	}

?>