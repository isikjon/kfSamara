<?php

	class clientscriptInfo {

		public $id, $name, $description, $image, $weekDays, $timeStart, $timeEnd, $dates, $dateStart, $dateEnd, $priority, $dateCreate;

		function __construct($data = null, $fromArray = false) {
			if (!is_null($data)) {
				if ($fromArray) {
					$this->id = isset($data['id']) ? (int)$data['id'] : 0;
					$this->name = isset($data['name']) ? $data['name'] : null;
					$this->description = isset($data['description']) ? $data['description'] : null;
					$this->image = isset($data['image']) ? $data['image'] : null;
					$this->weekDays = isset($data['weekDays']) ? $data['weekDays'] : null;
					$this->timeStart = isset($data['timeStart']) ? (int)$data['timeStart'] : 0;
					$this->timeEnd = isset($data['timeEnd']) ? (int)$data['timeEnd'] : 0;
					$this->dates = isset($data['dates']) ? $data['dates'] : null;
					$this->dateStart = isset($data['dateStart']) ? (int)$data['dateStart'] : 0;
					$this->dateEnd = isset($data['dateEnd']) ? (int)$data['dateEnd'] : 0;
					$this->priority = isset($data['priority']) ? (int)$data['priority'] : 0;
					$this->dateCreate = isset($data['dateCreate']) ? (int)$data['dateCreate'] : 0;
				}
				else {
					$this->id = (int)$data['Id'];
					$this->name = $data['Name'];
					$this->description = $data['Description'];
					$this->image = $data['Image'];
					$this->weekDays = $data['WeekDays'];
					$this->timeStart = (int)$data['TimeStart'];
					$this->timeEnd = (int)$data['TimeEnd'];
					$this->dates = $data['Dates'];
					$this->dateStart = (int)$data['DateStart'];
					$this->dateEnd = (int)$data['DateEnd'];
					$this->priority = (int)$data['Priority'];
					$this->dateCreate = (int)$data['DateCreate'];
				}
			}
			return $this;
		}

		public static function create($id, $name = null, $description = null, $image = null, $weekDays = null, $timeStart = null, $timeEnd = null, $dates = null, $dateStart = null, $dateEnd = null, $priority = null, $dateCreate = null) {
			$instance = new self(null);
			$instance->id = $id;
			$instance->name = $name;
			$instance->description = $description;
			$instance->image = $image;
			$instance->weekDays = $weekDays;
			$instance->timeStart = $timeStart;
			$instance->timeEnd = $timeEnd;
			$instance->dates = $dates;
			$instance->dateStart = $dateStart;
			$instance->dateEnd = $dateEnd;
			$instance->priority = $priority;
			$instance->dateCreate = $dateCreate;
			return $instance;
		}

	}

?>