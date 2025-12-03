<?php

	require_once __ENGINE		. 'clients.php';

	require_once __ENUMS		. 'commonstatus.php';


	Logs::add($_GET, 'ext.kiosk_client_get');
	
	$phone = isset($_GET['phone']) ? $_GET['phone'] : null;
	if (is_null($phone) || empty($phone)) {
		Logs::add('Client phone not set', 'ext.kiosk_client_get');
		throw new NotFoundException('Client phone not set');
	}

	$clients = new ClientsController($eo->db, 'clients');
	$clientInfo = $clients->byPhoneGetLite($phone);
	if ($clientInfo) {
		$output = new stdClass();
		$output->id = $clientInfo->id;
		$output->name = $clientInfo->name;
		$output->phone = $clientInfo->phone;
	} else $output = null;

?>