<?php

	class clientNewInfo {

		public $newUsers, $totalUsers, $date;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->newUsers = isset($data['newUsers']) ? (int)$data['newUsers'] : 0;
					$this->totalUsers = isset($data['totalUsers']) ? (int)$data['totalUsers'] : 0;
					$this->date = isset($data['Date']) ? $data['date'] : null;
				}
				else {
					$this->newUsers = (int)$data['NewUsers'];
					$this->totalUsers = (int)$data['TotalUsers'];
					$this->date = strtotime($data['Date']);
				}
			}
			return $this;
		}

	}

?>