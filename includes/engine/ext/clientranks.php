<?php

	require_once __ENGINE	. 'clientranktypes.php';

	require_once __ENUMS	. 'commonstatus.php';

	class ClientranksController extends ClientranksBaseController {

		public function byIdGet($id) {
			$res = $this->controller->byIdGet($id);
			Logs::add(null);
			return $res;
		}

		public function check($clientId) {
			$dateTill = time() - 2592000;
			$clientRankInfo = parent::get(['conditions' => [['k' => 'status', 'v' => CommonStatusEnum::ACTIVE], ['k' => 'clientId', 'v' => $clientId], ['k' => 'dateCreate', 'v' => $dateTill, 'op' => BaseConditionOperationTypeEnum::MORE]], 'orders' => [['k' => 'id', 'isd' => BaseOrderTypeEnum::DESC]]]);
			if (sizeof($clientRankInfo) === 0) return null;
			return $clientRankInfo[0];
		}

		public function checkExt($clientId) {
			$info = $this->check($clientId);
			if ($info === null) return null;
			$clientranktypes = new ClientranktypesController($this->conn, 'clientranktypes');
			$rankTypeInfo = $clientranktypes->get(['conditions' => [['k' => 'id', 'v' => $info->rankType]]]);
			if (sizeof($rankTypeInfo) === 0) return;
			return $rankTypeInfo[0];
		}

	}

?>