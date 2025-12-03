<?php

	class helper {
		private static $months = ['января','февраля','марта','апреля','мая','июня','июля','августа','сентября','октября','ноября','декабря'];

		public static function guidGet() {
			if (function_exists('com_create_guid') === true)
				return trim(com_create_guid(), '{}');
			$data = openssl_random_pseudo_bytes(16);
			$data[6] = chr(ord($data[6]) & 0x0f | 0x40);
			$data[8] = chr(ord($data[8]) & 0x3f | 0x80);
			return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
		}

		public static function expireGet() {
			return __TOKEN_EXPIRE === -1 ? -1 : date() + __TOKEN_EXPIRE;
		}

		public static function forbiddenKeysRemove($arr, $ctrl = null) {
			if (is_array($arr)) {
				for ($i = 0, $j = sizeof($arr); $i < $j; $i++) {
					if (isset($arr[$i]->password)) $arr[$i]->password = null;
					if ($ctrl === 'settings') {
						if ($arr[$i]->isSecret) {
							if ($arr[$i]->name) $arr[$i]->name = '';
							if ($arr[$i]->code) $arr[$i]->code = '';
							if ($arr[$i]->value) $arr[$i]->value = '';
							if ($arr[$i]->isSecret) $arr[$i]->isSecret = 0;
						}
					}
				}
			} else {
				if (isset($arr->password)) $arr->password = null;
				if ($ctrl === 'settings') {
					if ($arr->isSecret) {
						if ($arr->name) $arr->name = '';
						if ($arr->code) $arr->code = '';
						if ($arr->value) $arr->value = '';
						if ($arr->isSecret) $arr->isSecret = 0;
					}
				}
			}
			return $arr;
		}

		public static function rangeYears($start) {
			$current = date('Y');
			return strcmp($start, $current) === 0 ? $start : $start . '&ndash;' . $current;
		}

		public static function redirect($url = '') {
			header('location: ' . (empty($url) ? '/' : $url));
			exit();
		}

		public static function phoneFormatter($phone) {
			if (empty($phone)) return $phone;
			if (strlen($phone) !== 11) return $phone;
			return preg_replace('/(\d)(\d{1,3})(\d{1,3})(\d{1,2})(\d{1,2})/', '+$1 ($2) $3-$4-$5', $phone);
		}

		public static function phoneNormalize($phone) {
			if (empty($phone)) return $phone;
			$phone = preg_replace('/\s+/', '', $phone);
			$phone = preg_replace('/[^0-9]+/', '', $phone);
			if (strlen($phone) !== 11) return null;
			if ($phone[0] !== '7') {
				if ($phone[0] === '8') $phone[0] = '7';
				else $phone = null;
			}
			return $phone;
		}

		public static function maskName($name, $letters, $defaultName) {
			if (empty($name)) return $defaultName;
			return substr($name, 0, $letters) . str_repeat('*', strlen($name) - $letters);
		}

		public static function maskPhone($phone) {
			return substr($phone, 0, 3) . '***' . substr($phone, -2);
		}

		public static function dateGet($ts, $timeshow = false) {
			$day = (int)date('d', $ts);
			$month = (int)date('m', $ts);
			$year = date('Y', $ts);
			return sprintf('%s %s %s%s', $day, self::$months[$month-1], $year, $timeshow ? sprintf(', %s:%s', date('H', $ts), date('i', $ts)) : '');
		}

		public static function paramGet($data, $key) {
			$baseInfo = new baseInfo($data);
			$conditions = $baseInfo->conditions;
			foreach ($conditions as $c) {
				if ($c->key === $key) return $c->value;
			}
			return null;
		}

		public static function paramDataGet($data, $key) {
			$baseInfo = new baseInfo($data);
			return isset($baseInfo->data[$key]) ? $baseInfo->data[$key] : null;
		}

		public static function moneyFormatter($amount) {
			return str_replace('.00', '', number_format($amount, 2, '.', ' '));
		}

		public static function dayStartEndGet() {
			date_default_timezone_set('Europe/Samara');
			return array(strtotime('today', time()), strtotime('tomorrow', time()) - 1);
		}

		public static function generateCode($len = 8) {
			$promoCode = '';
			$characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
			$codeLength = $len;
			for ($i = 0; $i < $codeLength; $i++) {
				$promoCode .= $characters[rand(0, strlen($characters) - 1)];
			}
			return $promoCode;
		}

		public static function markdownEscape($text, $isasterix = true) {
			$text = str_replace(
				['_', '[', ']', '(', ')', '~', '`', '>', '#', '+', '-', '=', '|', '{', '}', '.', '!'],
				['\\_', '\\[', '\\]', '\\(', '\\)', '\\~', '\\`', '\\', '\\#', '\\+', '\\-', '\\=', '\\|', '\\{', '\\}', '\\.', '\\!'],
				$text);
			if ($isasterix) $text = self::markdownEscapeAsterix($text);
			return $text;
		}

		public static function markdownEscapeAsterix($text) {
			return str_replace('*', '\\*', $text);
		}

	}

?>