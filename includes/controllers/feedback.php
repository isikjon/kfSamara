<?php

	$clientName = null;
	$clientId = (int)cookies::get('user_id');
	if ($clientId !== 0) {
		$clientInfo = $clients->get(array('conditions' => array(array('k' => 'id', 'v' => $clientId))));
		if (sizeof($clientInfo) !== 0) $clientName = $clientInfo[0]->name;
	}

?>