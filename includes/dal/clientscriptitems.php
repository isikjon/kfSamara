<?php

	require_once __DAL			. 'base.php';
	require_once __ENTITIES		. 'clientscriptitem.php';

	class ClientscriptitemsBase extends Base {

		public function get($conditions, $orders, $limits) {
			$stmt = $this->conn->prepare('SELECT * FROM clientscriptitems' . parent::conditions($conditions) . parent::orders($orders) . parent::limits($limits));
			$stmt->execute();
			return parent::set($stmt, true, 'clientscriptitemInfo');
		}

		public function add(clientscriptitemInfo $data) {
			$stmt = $this->conn->prepare('INSERT INTO clientscriptitems ( ClientScriptId, ClientScriptProductId, ItemName ) VALUES ( ' . parent::value(isset($data->clientScriptId) ? $data->clientScriptId : NULL) . ', ' . parent::value(isset($data->clientScriptProductId) ? $data->clientScriptProductId : NULL) . ', ' . parent::quote(isset($data->itemName) ? $data->itemName : NULL) . ' )');
			$stmt->execute();
			return array('id' => $this->conn->lastInsertId());
		}

		public function update(clientscriptitemInfo $data, $conditions) {
			$this->conn->prepare('UPDATE clientscriptitems SET ' . parent::updates($data) . parent::conditions($conditions))->execute();
		}

		public function delete($conditions) {
			$this->conn->prepare('DELETE FROM clientscriptitems' . parent::conditions($conditions))->execute();
		}

	}

	require_once 'ext/clientscriptitems.php';

?>