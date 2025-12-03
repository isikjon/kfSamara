<?php

	class OrderRatingTypeEnum {
		const BAD	= 1;
		const GOOD	= 2;

		public static function get($id) {
			switch ($id) {
				case self::GOOD:
					return 'Все хорошо!';
				case self::BAD:
					return 'Не понравилось!';
			}
		}

	}

?>