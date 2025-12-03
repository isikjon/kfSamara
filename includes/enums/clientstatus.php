<?php

	class ClientStatusEnum {
		const ACTIVE	= 0;
		const BANNED	= 1;
		const DELETED	= 2;

		public static function get($id) {
			switch ($id) {
				case self::ACTIVE:
					return 'Активен';
				case self::BANNED:
					return 'Забанен';
				case self::DELETED:
					return 'Удален';
			}
		}

	}

?>