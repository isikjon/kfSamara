<?php

	class MeasureTypeEnum {
		const PIECES		= 0;
		const KILOGRAM		= 1;
		const GRAMS			= 2;
		const LITER			= 3;
		const MILLILITER	= 4;

		public static function get($id) {
			switch ($id) {
				case self::PIECES:
					return 'шт';
				case self::KILOGRAM:
					return 'кг';
				case self::GRAMS:
					return 'г';
				case self::LITER:
					return 'л';
				case self::MILLILITER:
					return 'мл';
			}
		}

	}

?>