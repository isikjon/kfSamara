<?php

	$data = $_GET;
	Logs::add($data, 'tinkoff.pay.success');

	header('Location: /payment/success');
	exit;

?>