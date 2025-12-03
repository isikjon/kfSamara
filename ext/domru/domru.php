<?php

	require_once __ENGINE		. 'clients.php';

	require_once __ENUMS		. 'clientstatus.php';


	$clients = new ClientsController($eo->db, 'clients');
	$res = $clients->get(['conditions' => [['k' => 'status', 'v' => ClientStatusEnum::ACTIVE]], 'orders' => [['k' => 'id', 'isd' => BaseOrderTypeEnum::DESC]]]);
	// тут какие-то действия

	const CMD_HISTORY = 0;
	const CMD_EVENT = 1;
	const CMD_STATUS = 2;
	const CMD_RATING = 3;

	const COMMANDS = [
		0 => 'history',
		1 => 'event', 
		2 => 'status', 
		3 => 'rating',
	];

	const TYPE_INCOMING = 0;
	const TYPE_ACCEPTED = 1;
	const TYPE_COMPLETED = 2;
	const TYPE_CANCELLED = 3;
	const TYPE_OUTGOING = 4;
	const TYPE_TRANSFERRED = 5;
	const TYPE_PROCESSED = 6;

	const TYPES = [
		0 => 'INCOMING',
		1 => 'ACCEPTED',
		2 => 'COMPLETED',
		3 => 'CANCELLED',
		4 => 'OUTGOING',
		5 => 'TRANSFERRED',
		6 => 'PROCESSED'
	];

	if (!isset($parsedData['cmd']) || !isset($parsedData['type'])) {
		header('HTTP/1.0 403 Forbidden');
		echo '{"error":{"message":"Event type or command not specified","code":3}}';
		exit;
	}

	require_once __DAL		. 'domruevents.php';

	require_once __ENGINE	. 'domruevents.php';
	

	$db = new DomrueventsController($database->getConnection(), 'domruevents');

	function prepareCall(DomrueventsController $db, array $input_data): bool {
		if (!isset($input_data['callid']) || !isset($input_data['type']) || !isset($input_data['phone']) || !isset($input_data['diversion']) || !isset($input_data['user'])) return false;
		$conditions = [['k' => 'callId', 'v' => $input_data['callid']]];
		if ($input_data['cmd'] !== 'event') return false;
		$data = [
			'callId' => $input_data['callid'],
			'status' => ($status = array_search($input_data['type'], TYPES)),
			'phone' => $input_data['phone'],
			'diversion' => $input_data['diversion'],
			'user' => $input_data['user']
		];
		if (count($db->get(['conditions' => $conditions]))) {
			try {
				$db->update(['data' => $data, 'conditions' => $conditions]);
			} catch (Exception $e) {
				file_put_contents(__DIR__ . '/txt.txt', print_r($e->getMessage(), 1) . PHP_EOL, FILE_APPEND);
				return false;
			}
		} else {
			try {
				$data['incoming'] = $status === 0 ? 1 : 0;
				$db->add(['data' => $data]);
			} catch (Exception $e) {
				file_put_contents(__DIR__ . '/txt.txt', print_r($e->getMessage(), 1) . PHP_EOL, FILE_APPEND);
				return false;
			}
		}
		return true;
	}

	prepareCall($db, $parsedData);

	function request(array $data) {
		$url = __DOMRU_URL . 'history/json';
		$apiKey = __DOMRU_OUT_KEY;

		$queryString = http_build_query(['period' => 'today', 'type' => 'all', 'limit' => 5]);

		$url .= '?' . $queryString;

		$curl = curl_init();

		curl_setopt($curl, CURLOPT_URL, $url);
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($curl, CURLOPT_HTTPGET , true);
		curl_setopt($curl, CURLOPT_HTTPHEADER, ['X-API-KEY: '. $apiKey]);

		$response = curl_exec($curl);

		if (curl_errno($curl)) {
			$error_message = curl_error($curl);
			echo "Error: " . $error_message;
		} else {
			
		}

		curl_close($curl);
	}

?>