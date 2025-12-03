<?php
	#ENGINE / EXT
	class ClientblacklistsController extends ClientblacklistsBaseController {

		public function byPhoneGet($data) {
			$phone = isset($data['phone']) ? $data['phone'] : '';
			$res = $this->controller->byPhoneGet($phone);
			Logs::add(null);
			return $res;
		}
	}

?>