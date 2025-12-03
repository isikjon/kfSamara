<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'clientscript.php';

	class ClientscriptsBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM clientscripts' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'clientscriptInfo');
		}

		public function add(clientscriptInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO clientscripts ( Name, Description, Image, WeekDays, TimeStart, TimeEnd, Dates, DateStart, DateEnd, Priority, DateCreate ) VALUES ( ' . parent::quote(isset($data->name) ? $data->name : NULL) . ', ' . parent::quote(isset($data->description) ? $data->description : NULL) . ', ' . parent::quote(isset($data->image) ? $data->image : NULL) . ', ' . parent::quote(isset($data->weekDays) ? $data->weekDays : NULL) . ', ' . parent::value(isset($data->timeStart) ? $data->timeStart : NULL) . ', ' . parent::value(isset($data->timeEnd) ? $data->timeEnd : NULL) . ', ' . parent::quote(isset($data->dates) ? $data->dates : NULL) . ', ' . parent::value(isset($data->dateStart) ? $data->dateStart : NULL) . ', ' . parent::value(isset($data->dateEnd) ? $data->dateEnd : NULL) . ', ' . parent::value(isset($data->priority) ? $data->priority : NULL) . ', UNIX_TIMESTAMP() )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(clientscriptInfo $data, $conditions) {
			$this->conn->prepare('UPDATE clientscripts SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM clientscripts' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/clientscripts.php';

?>