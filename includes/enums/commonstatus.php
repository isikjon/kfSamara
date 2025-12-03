<?php

	class CommonStatusEnum {
		const IN_ACTIVE	= 0;
		const ACTIVE	= 1;

		public static function get($id) {
			switch ($id) {
				case self::ACTIVE:
					return 'Активен';
				case self::IN_ACTIVE:
					return 'Не активен';
			}
		}

	}

?>