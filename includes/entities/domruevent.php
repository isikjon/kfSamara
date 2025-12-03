<?php

	class domrueventInfo {

		public $id, $callId, $phone, $user, $diversion, $status, $incoming, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->callId = isset($data['callId']) ? $data['callId'] : null;
					$this->phone = isset($data['phone']) ? $data['phone'] : null;
					$this->user = isset($data['user']) ? $data['user'] : null;
					$this->diversion = isset($data['diversion']) ? $data['diversion'] : null;
					$this->status = isset($data['status']) ? (int)$data['status'] : 0;
					$this->incoming = isset($data['incoming']) ? (int)$data['incoming'] : 0;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->callId = $data['CallId'];
					$this->phone = $data['Phone'];
					$this->user = $data['User'];
					$this->diversion = $data['Diversion'];
					$this->status = (int)$data['Status'];
					$this->incoming = (int)$data['Incoming'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $callId = null, $phone = null, $user = null, $diversion = null, $status = null, $incoming = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->callId = $callId;
			$instance->phone = $phone;
			$instance->user = $user;
			$instance->diversion = $diversion;
			$instance->status = $status;
			$instance->incoming = $incoming;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>