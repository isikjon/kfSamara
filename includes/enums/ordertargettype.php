<?php

	class OrderTargetTypeEnum {
		const DISPATCHER	= 0;
		const OPERATOR		= 1;
		const WEBSITE		= 2;
		const IOS			= 3;
		const ANDROID		= 4;
		const VK			= 5;
		const ROBOT			= 6;
		const KIOSK			= 7;

		private static $names = array(
			'оператор',
			'в зале',
			'сайт',
			'iOS',
			'Android',
			'ВКонтакте',
			'Голосовой робот',
			'Киоск'
		);

		public static function get($id) {
			return self::$names[$id];
		}

	}

?>