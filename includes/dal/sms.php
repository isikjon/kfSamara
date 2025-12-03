<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'sms.php';

	class Sms extends Base {

		private $host		= __SMS_API_URL;
		private $port		= __SMS_API_PORT;
		private $login		= __SMS_LOGIN;
		private $password	= __SMS_PASSWORD;
		private $sender		= __SMS_SENDER;
		private $wapurl		= __SMS_WAPURL;

		private $phones		= array('79172625453',
									'79869170593',
									//'79879166897',
									// reserved
									'79000000000',
									'79111111111',
									'79222222222',
									'79333333333',
									'79444444444',
									'79555555555',
									'79666666666',
									'79777777777',
									'79888888888',
									'79999999999',
									// reserved
									'79111111100',
									'79111111101',
									'79111111102',
									'79111111103',
									'79111111104',
									'79111111105',
									'79111111106',
									'79111111107',
									'79111111108',
									'79111111109'
								);

		private $forbiddenPhone	= array('79117541069','79964317979','79514107312','79204155055','79325311758','79298413606','79192460101','79681425880','79020640611','79164949969');

		public function get($conditions, $orders, $limits) {
			$phone = null;
			$code = null;
			foreach ($conditions as $c) {
				if ($c->key === 'phone') $phone = $c->value;
				if ($c->key === 'code') $code = $c->value;
			}
			if (in_array($phone, $this->phones)) {
				if ($code === '0000') {
					return array(smsInfo::create(0, $phone, null, $code));
				}
			}
			$stmt = $this->conn->prepare('SELECT * FROM sms' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'smsInfo');
		}

		public function add(smsInfo $data) {
			if (in_array($data->phone, $this->forbiddenPhone)) throw new ForbiddenException('You are forbidden');
			if (in_array($data->phone, $this->phones)) $code = '0000';
			else {
				$code = $this->codeGen();
				$text = 'Код подтверждения ' . $code . ' ';
				$date = time() - (60 * 60 * 12);
				$stmt = $this->conn->prepare(sprintf('SELECT * FROM sms WHERE phone = "%s" AND DateCreate > %s ORDER BY 1 DESC', $data->phone, $date));
				$stmt->execute();
				$res = parent::set($stmt, true, 'smsInfo');
				if (sizeof($res) >= 4) {
					Logs::add('More SMS for phone: ' . $data->phone);
					$this->save($data->phone, $text, $code, 'stop. more sms');
					throw new Exception('SMS Error. More SMS for phone: ' . $data->phone);
				}
				$response = $this->sendMessage($this->host, $this->port, $this->login, $this->password, $data->phone, $text, $this->sender, $this->wapurl);
				$this->save($data->phone, $text, $code, $response);
			}
			return array('code' => $code);
		}

		public function update(smsInfo $data) { }

		public function delete(smsInfo $data) {
			$this->conn->prepare('DELETE FROM sms WHERE Id=' . $data->id)->execute();
		}

		public function text($phone, $text) {
			$response = $this->sendMessage($this->host, $this->port, $this->login, $this->password, $phone, $text, $this->sender, $this->wapurl);
			return array('response' => $response);
		}

		// private

		private function save($phone, $text, $code, $response) {
			$stmt = $this->conn->prepare('INSERT INTO sms ( Phone, Text, Code, Session, DateCreate ) VALUES ( ' .  parent::quote($phone) . ', ' .  parent::quote($text) . ', ' .  parent::quote($code) . ', ' . parent::quote($response) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
		}

		private function sendMessage($host, $port, $login, $password, $phone, $text, $sender = false, $wapurl = false) {
			$fp = fsockopen($host, $port, $errno, $errstr);
			if (!$fp) return "errno: $errno \nerrstr: $errstr\n";
			fwrite($fp, 'GET /send/' .
				'?phone=' . rawurlencode($phone) .
				'&text=' . rawurlencode($text) .
				($sender ? 'sender=' . rawurlencode($sender) : '') .
				($wapurl ? '&wapurl=' . rawurlencode($wapurl) : '') .
				" HTTP/1.0\n");
			fwrite($fp, 'Host: ' . $host . "\r\n");
			if ($login !== '')
				fwrite($fp, 'Authorization: Basic ' . base64_encode($login . ':' . $password) . "\n");
			fwrite($fp, "\n");
			$response = '';
			while(!feof($fp)) $response .= fread($fp, 1);
			fclose($fp);
			list($other, $responseBody) = explode("\r\n\r\n", $response, 2);
			return $responseBody;
		}

		private function codeGen() {
			return sprintf('%04d', mt_rand(0, 9999));
		}
	}

?>