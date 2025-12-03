<?php

	class OrderStatusEnum {
		const USER_ADDED			= 0;
		const USER_PAID				= 1;
		const OPERATOR_WAIT			= 2;
		const COOK_WAIT				= 3;
		const COOK_ACCEPTED			= 4;
		const COOK_DONE				= 5;
		const COLLECTOR_WAIT		= 6;
		const COLLECTOR_ACCEPTED	= 7;
		const COLLECTOR_DONE		= 8;
		const LOGIST_WAIT			= 9;
		const LOGIST_ACCEPTED		= 10;
		const LOGIST_DONE			= 11;
		const COURIER_WAIT			= 12;
		const COURIER_ACCEPTED		= 13;
		const COURIER_IN_ROUTE		= 14;
		const COURIER_DONE			= 15;
		const CANCEL				= 16;
		const REFUND				= 17;
		const FINISH				= 18;
		const HOLD					= 19;
		const HIDE					= 20;
		const ARCHIVE				= 21;
		const WAITING_USER_ADDED	= 22;
		const WAITING_USER_PAID		= 23;
		const ROBOT_PREPARE			= 24;
		const KIOSK_PREPARE			= 25;

		private static $names = array(
			'создан',
			'оплачен',
			'ожидание распределения',
			'ожидание готовки',
			'готовится',
			'приготовлен',
			'ожидание сборки',
			'сборка',
			'собран',
			'ожидание распределения',
			'выбор курьера',
			'курьер назначен',
			'ожидание курьера',
			'принят курьером',
			'в пути',
			'доставлен',
			'отменен',
			'деньги возвращены',
			'завершен',
			'отложен',
			'скрыт',
			'архив',
			'отложен. создан',
			'отложен. оплачен',
			'предзаказ через робота',
			'предзаказ через киоск'
		);

		public static function get($id) {
			return self::$names[$id];
		}

	}

?>