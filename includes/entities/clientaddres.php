<?php

	class clientaddresInfo {

		public $id, $clientId, $address, $room, $entrance, $intercom, $floor, $latitude, $longitude, $comment, $status, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->clientId = isset($data['clientId']) ? (int)$data['clientId'] : 0;
					$this->address = isset($data['address']) ? $data['address'] : null;
					$this->room = isset($data['room']) ? $data['room'] : null;
					$this->entrance = isset($data['entrance']) ? $data['entrance'] : null;
					$this->intercom = isset($data['intercom']) ? $data['intercom'] : null;
					$this->floor = isset($data['floor']) ? $data['floor'] : null;
					$this->latitude = isset($data['latitude']) ? (double)$data['latitude'] : 0;
					$this->longitude = isset($data['longitude']) ? (double)$data['longitude'] : 0;
					$this->comment = isset($data['comment']) ? $data['comment'] : null;
					$this->status = isset($data['status']) ? (int)$data['status'] : 0;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->clientId = (int)$data['ClientId'];
					$this->address = $data['Address'];
					$this->room = $data['Room'];
					$this->entrance = $data['Entrance'];
					$this->intercom = $data['Intercom'];
					$this->floor = $data['Floor'];
					$this->latitude = (double)$data['Latitude'];
					$this->longitude = (double)$data['Longitude'];
					$this->comment = $data['Comment'];
					$this->status = (int)$data['Status'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $clientId = null, $address = null, $room = null, $entrance = null, $intercom = null, $floor = null, $latitude = null, $longitude = null, $comment = null, $status = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->clientId = $clientId;
			$instance->address = $address;
			$instance->room = $room;
			$instance->entrance = $entrance;
			$instance->intercom = $intercom;
			$instance->floor = $floor;
			$instance->latitude = $latitude;
			$instance->longitude = $longitude;
			$instance->comment = $comment;
			$instance->status = $status;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>