<?php

	require_once __ENTITIES		. 'file.php';

	class Files {

		public function add(fileInfo $data) {
			$path = sprintf('%s%s/%s/%s', __ASSETS, 'chats', $data->type, $_FILES['file']['name']);
			$out = @move_uploaded_file($_FILES['file']['tmp_name'], $path);

			return null;
		}

		public function delete(fileInfo $data) {
			$idx = $data->index === 0 ? '' : '_' . $data->index;
			@unlink(sprintf('%s%s/%ss/%s', __ASSETS, 'chats', $data->type, $data->name));
		}

	}

?>