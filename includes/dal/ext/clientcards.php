<?php

	class Clientcards extends ClientcardsBase {

		public function byClientIdGet($id) {
			$stmt = $this->conn->prepare('SELECT * FROM clientcards WHERE ClientId = ' . $id);
			$stmt->execute();
			return parent::set($stmt, false, 'clientcardInfo');
		}

	}

?>