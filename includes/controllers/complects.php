<?php

	$id = isset($eo->uri->path[1]) ? $eo->uri->path[1] : null;

	require_once __ENGINE	. 'orders.php';

	require_once __ENUMS	. 'commonstatus.php';


	$orderHollidays = $orders->holidays($clientId);
	$complect = null;
	for ($i = 0, $j = sizeof($orderHollidays); $i < $j; $i++) {
		if ($orderHollidays[$i]->id === (int)$id) $complect = $orderHollidays[$i];
	}
	if ($complect === null) throw new NotFoundException(sprintf('Complect %s not found', $id));
	$complectJSON = json_encode($complect);


	function complectPriceGet($items) {
		$price = array_reduce($items, function($res, $a) {
			return $res + (($a->details->priceDiscount ? $a->details->priceDiscount : $a->details->price));
		});
		return $price;
	}

?>