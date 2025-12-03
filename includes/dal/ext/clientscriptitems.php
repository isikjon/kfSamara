<?php

	class Clientscriptitems extends ClientscriptitemsBase {

		public function byIdGetAll($id) {
			$stmt = $this->conn->prepare('SELECT * FROM clientscriptitems WHERE ClientScriptId = ' . $id);
			$stmt->execute();
			return parent::set($stmt, true, 'clientscriptitemInfo');
		}

	}

?>