<?php

	$data = $_GET;
	Logs::add($data, 'tinkoff.pay.fail');

	header('Location: /payment/fail');
	exit;

?>